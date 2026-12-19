<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display the transactions report page.
     */
    public function transactions(): View
    {
        return view('reports.transactions');
    }

    /**
     * Return filtered transactions report data and summary as JSON.
     */
    public function transactionsApi(Request $request): JsonResponse
    {
        $query = Order::query()
            ->with(['member:id,member_code,name', 'user:id,name', 'items']);

        if ($request->filled('start_date')) {
            $query->whereDate('ordered_at', '>=', $request->string('start_date')->toString());
        }

        if ($request->filled('end_date')) {
            $query->whereDate('ordered_at', '<=', $request->string('end_date')->toString());
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->string('payment_method')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $orders = $query->latest('ordered_at')->get();

        $rows = $orders->map(fn (Order $order): array => [
            'id' => $order->id,
            'invoice_number' => $order->invoice_number,
            'ordered_at' => $order->ordered_at?->toIso8601String(),
            'ordered_at_label' => $order->ordered_at?->format('d M Y H:i') ?? '-',
            'member_name' => $order->member?->name ?? 'Walk-in / Umum',
            'cashier_name' => $order->user?->name ?? '-',
            'items_count' => (int) $order->items->sum('quantity'),
            'subtotal' => $order->subtotal,
            'discount' => $order->discount,
            'total' => $order->total,
            'paid_amount' => $order->paid_amount,
            'change_amount' => $order->change_amount,
            'payment_method' => $order->payment_method,
            'status' => $order->status,
            'notes' => $order->notes,
            'items' => $order->items->map(fn ($item): array => [
                'product_name' => $item->product_name,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'subtotal' => $item->subtotal,
            ])->values()->all(),
        ]);

        $completedOrders = $orders->where('status', 'Completed');

        return response()->json([
            'data' => $rows->values(),
            'summary' => [
                'total_transactions' => $orders->count(),
                'total_revenue' => (int) $completedOrders->sum('total'),
                'total_discount' => (int) $completedOrders->sum('discount'),
                'total_items_sold' => (int) $completedOrders->sum(fn (Order $order): int => (int) $order->items->sum('quantity')),
            ],
        ]);
    }
}
