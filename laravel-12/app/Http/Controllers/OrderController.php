<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Member;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display the POS / order creation page.
     */
    public function index(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        $members = Member::query()
            ->where('status', 'Active')
            ->orderBy('name')
            ->get(['id', 'member_code', 'name', 'points']);

        return view('transactions.order', [
            'categories' => $categories,
            'members' => $members,
        ]);
    }

    /**
     * Return products with live stock as JSON for the order page.
     */
    public function productsApi(): JsonResponse
    {
        $products = Product::query()
            ->with('category:id,name')
            ->orderBy('name')
            ->get()
            ->map(fn (Product $product): array => [
                'id' => $product->id,
                'category_id' => $product->category_id,
                'category_name' => $product->category?->name ?? 'Uncategorized',
                'name' => $product->name,
                'price' => $product->price,
                'stock' => $product->stock,
                'image_url' => $product->image && Storage::disk('public')->exists($product->image)
                    ? Storage::disk('public')->url($product->image)
                    : null,
            ]);

        return response()->json($products);
    }

    /**
     * Store a newly created order transaction.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => ['nullable', 'exists:members,id'],
            'discount' => ['nullable', 'integer', 'min:0'],
            'paid_amount' => ['required', 'integer', 'min:0'],
            'payment_method' => ['required', Rule::in(['Cash', 'QRIS', 'Transfer'])],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $requestedQuantities = [];

        foreach ($validated['items'] as $item) {
            $productId = (int) $item['product_id'];
            $requestedQuantities[$productId] = ($requestedQuantities[$productId] ?? 0) + (int) $item['quantity'];
        }

        $order = DB::transaction(function () use ($validated, $requestedQuantities): Order {
            $products = Product::query()
                ->whereKey(array_keys($requestedQuantities))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $lineItems = [];

            foreach ($requestedQuantities as $productId => $quantity) {
                $product = $products->get($productId);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk yang dipilih tidak ditemukan.',
                    ]);
                }

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Stok produk \"{$product->name}\" tidak mencukupi (tersisa {$product->stock}).",
                    ]);
                }

                $lineSubtotal = $product->price * $quantity;
                $subtotal += $lineSubtotal;

                $lineItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $discount = (int) ($validated['discount'] ?? 0);

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount' => 'Diskon tidak boleh melebihi subtotal.',
                ]);
            }

            $total = $subtotal - $discount;
            $paidAmount = (int) $validated['paid_amount'];

            if ($paidAmount < $total) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Nominal bayar kurang dari total belanja.',
                ]);
            }

            $order = Order::create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'member_id' => $validated['member_id'] ?? null,
                'user_id' => auth()->id(),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'paid_amount' => $paidAmount,
                'change_amount' => $paidAmount - $total,
                'payment_method' => $validated['payment_method'],
                'status' => 'Completed',
                'notes' => $validated['notes'] ?? null,
                'ordered_at' => now(),
            ]);

            foreach ($lineItems as $line) {
                /** @var Product $product */
                $product = $line['product'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $line['quantity'],
                    'subtotal' => $line['subtotal'],
                ]);

                $product->decrement('stock', $line['quantity']);
            }

            if (! empty($validated['member_id'])) {
                $earnedPoints = intdiv($total, 10000);

                if ($earnedPoints > 0) {
                    Member::query()->whereKey($validated['member_id'])->increment('points', $earnedPoints);
                }
            }

            return $order->load(['member:id,member_code,name', 'user:id,name', 'items']);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Order {$order->invoice_number} berhasil diproses.",
                'data' => $order,
            ], 201);
        }

        return redirect()
            ->route('orders.index')
            ->with('success', "Order {$order->invoice_number} berhasil diproses.");
    }

    /**
     * Display the specified order as JSON.
     */
    public function show(Order $order): JsonResponse
    {
        return response()->json([
            'data' => $order->load(['member:id,member_code,name', 'user:id,name', 'items']),
        ]);
    }

    /**
     * Generate a unique invoice number for today.
     */
    private function generateInvoiceNumber(): string
    {
        $prefix = 'TRX-'.now()->format('Ymd').'-';
        $latestInvoice = Order::query()
            ->where('invoice_number', 'like', $prefix.'%')
            ->orderByDesc('invoice_number')
            ->value('invoice_number');

        $sequence = $latestInvoice ? ((int) substr($latestInvoice, -4)) + 1 : 1;
        $invoice = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);

        while (Order::query()->where('invoice_number', $invoice)->exists()) {
            $sequence++;
            $invoice = $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
        }

        return $invoice;
    }
}
