<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Order::count() > 0) {
            return;
        }

        $products = Product::all();

        if ($products->isEmpty()) {
            return;
        }

        $memberIds = Member::pluck('id');
        $userIds = User::pluck('id');
        $paymentMethods = ['Cash', 'QRIS', 'Transfer'];

        for ($i = 1; $i <= 12; $i++) {
            $orderedAt = $i <= 3
                ? now()->subMinutes($i * 25)
                : now()->subDays($i - 2)->subHours(random_int(1, 8));

            $selectedProducts = $products->random(min($products->count(), random_int(1, 4)));
            $subtotal = 0;
            $itemsPayload = [];

            foreach ($selectedProducts as $product) {
                $qty = random_int(1, 3);
                $lineSubtotal = $product->price * $qty;
                $subtotal += $lineSubtotal;

                $itemsPayload[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $qty,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $discount = $subtotal >= 100000 ? 10000 : 0;
            $total = max(0, $subtotal - $discount);
            $paymentMethod = $paymentMethods[array_rand($paymentMethods)];
            $paidAmount = $paymentMethod === 'Cash'
                ? (int) (ceil($total / 10000) * 10000)
                : $total;

            $order = Order::create([
                'invoice_number' => 'TRX-'.$orderedAt->format('Ymd').'-'.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                'member_id' => $memberIds->isNotEmpty() && random_int(1, 100) <= 65 ? $memberIds->random() : null,
                'user_id' => $userIds->isNotEmpty() ? $userIds->random() : null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'paid_amount' => $paidAmount,
                'change_amount' => $paidAmount - $total,
                'payment_method' => $paymentMethod,
                'status' => 'Completed',
                'notes' => $i === 1 ? 'Sample order hari ini' : null,
                'ordered_at' => $orderedAt,
            ]);

            foreach ($itemsPayload as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    ...$item,
                ]);
            }
        }
    }
}
