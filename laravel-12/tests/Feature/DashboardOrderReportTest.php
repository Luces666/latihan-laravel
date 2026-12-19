<?php

use App\Models\Category;
use App\Models\Member;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;

test('dashboard renders real summary metrics, recent orders, low stock products, and sidebar links', function () {
    $category = Category::factory()->create(['name' => 'Minuman']);
    $member = Member::factory()->create(['name' => 'Andi Wijaya', 'status' => 'Active']);
    Product::factory()->create(['category_id' => $category->id, 'name' => 'Produk Stok Tipis', 'stock' => 4]);
    Product::factory()->create(['category_id' => $category->id, 'name' => 'Produk Stok Aman', 'stock' => 50]);
    User::factory()->count(2)->create();

    $order = Order::factory()->create([
        'invoice_number' => 'TRX-20261219-9001',
        'member_id' => $member->id,
        'subtotal' => 75000,
        'discount' => 5000,
        'total' => 70000,
        'paid_amount' => 100000,
        'change_amount' => 30000,
        'status' => 'Completed',
        'ordered_at' => now(),
    ]);
    OrderItem::factory()->create([
        'order_id' => $order->id,
        'quantity' => 3,
        'price' => 25000,
        'subtotal' => 75000,
    ]);

    $response = $this->get(route('dashboard'));

    $response
        ->assertOk()
        ->assertSee('Dashboard')
        ->assertSee('TRX-20261219-9001')
        ->assertSee('Andi Wijaya')
        ->assertSee('Produk Stok Tipis')
        ->assertSee('70.000')
        ->assertSee(route('dashboard'), false)
        ->assertSee(route('orders.index'), false)
        ->assertSee(route('reports.transactions'), false);
});

test('order page renders and products api returns live stock with category name', function () {
    $category = Category::factory()->create(['name' => 'Snack']);
    $product = Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Keripik Kentang',
        'price' => 12000,
        'stock' => 18,
    ]);

    $this->get(route('orders.index'))
        ->assertOk()
        ->assertSee('Keranjang Order')
        ->assertSee(route('orders.store'), false);

    $this->getJson(route('orders.products.api'))
        ->assertOk()
        ->assertJsonFragment([
            'id' => $product->id,
            'name' => 'Keripik Kentang',
            'category_name' => 'Snack',
            'price' => 12000,
            'stock' => 18,
        ]);
});

test('creating an order computes totals server-side, decrements stock, and awards member points', function () {
    $member = Member::factory()->create(['points' => 10]);
    $productA = Product::factory()->create(['name' => 'Kopi Susu', 'price' => 15000, 'stock' => 10]);
    $productB = Product::factory()->create(['name' => 'Roti Bakar', 'price' => 20000, 'stock' => 5]);

    $response = $this->postJson(route('orders.store'), [
        'member_id' => $member->id,
        'discount' => 5000,
        'paid_amount' => 100000,
        'payment_method' => 'Cash',
        'notes' => 'Tanpa es batu',
        'items' => [
            ['product_id' => $productA->id, 'quantity' => 2],
            ['product_id' => $productB->id, 'quantity' => 1],
            ['product_id' => $productA->id, 'quantity' => 1],
        ],
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.subtotal', 65000)
        ->assertJsonPath('data.discount', 5000)
        ->assertJsonPath('data.total', 60000)
        ->assertJsonPath('data.paid_amount', 100000)
        ->assertJsonPath('data.change_amount', 40000)
        ->assertJsonPath('data.status', 'Completed');

    $productA->refresh();
    $productB->refresh();
    $member->refresh();

    expect($productA->stock)->toBe(7);
    expect($productB->stock)->toBe(4);
    expect($member->points)->toBe(16);

    $orderId = $response->json('data.id');
    $this->getJson(route('orders.show', $orderId))
        ->assertOk()
        ->assertJsonPath('data.id', $orderId)
        ->assertJsonCount(2, 'data.items');
});

test('creating an order rejects insufficient stock, excessive discount, and underpayment', function () {
    $product = Product::factory()->create(['name' => 'Limited Item', 'price' => 25000, 'stock' => 2]);

    $this->postJson(route('orders.store'), [
        'payment_method' => 'Cash',
        'paid_amount' => 100000,
        'items' => [
            ['product_id' => $product->id, 'quantity' => 3],
        ],
    ])->assertUnprocessable()->assertJsonValidationErrors(['items']);

    $this->postJson(route('orders.store'), [
        'payment_method' => 'Cash',
        'discount' => 60000,
        'paid_amount' => 0,
        'items' => [
            ['product_id' => $product->id, 'quantity' => 2],
        ],
    ])->assertUnprocessable()->assertJsonValidationErrors(['discount']);

    $this->postJson(route('orders.store'), [
        'payment_method' => 'Cash',
        'discount' => 0,
        'paid_amount' => 10000,
        'items' => [
            ['product_id' => $product->id, 'quantity' => 2],
        ],
    ])->assertUnprocessable()->assertJsonValidationErrors(['paid_amount']);

    $product->refresh();
    expect($product->stock)->toBe(2);
    $this->assertDatabaseCount('orders', 0);
});

test('transactions report page renders and api filters orders with accurate summary', function () {
    $member = Member::factory()->create(['name' => 'Dewi Lestari']);

    $matchingOrder = Order::factory()->create([
        'invoice_number' => 'TRX-20261215-0001',
        'member_id' => $member->id,
        'subtotal' => 50000,
        'discount' => 5000,
        'total' => 45000,
        'payment_method' => 'QRIS',
        'status' => 'Completed',
        'ordered_at' => '2026-12-15 10:00:00',
    ]);
    OrderItem::factory()->create([
        'order_id' => $matchingOrder->id,
        'quantity' => 2,
        'price' => 25000,
        'subtotal' => 50000,
    ]);

    Order::factory()->create([
        'invoice_number' => 'TRX-20261201-0002',
        'subtotal' => 30000,
        'discount' => 0,
        'total' => 30000,
        'payment_method' => 'Cash',
        'status' => 'Completed',
        'ordered_at' => '2026-12-01 09:00:00',
    ]);

    $this->get(route('reports.transactions'))
        ->assertOk()
        ->assertSee('Laporan Transaksi');

    $response = $this->getJson(route('reports.transactions.api', [
        'start_date' => '2026-12-10',
        'end_date' => '2026-12-19',
        'payment_method' => 'QRIS',
        'status' => 'Completed',
    ]));

    $response
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.invoice_number', 'TRX-20261215-0001')
        ->assertJsonPath('data.0.member_name', 'Dewi Lestari')
        ->assertJsonPath('summary.total_transactions', 1)
        ->assertJsonPath('summary.total_revenue', 45000)
        ->assertJsonPath('summary.total_discount', 5000)
        ->assertJsonPath('summary.total_items_sold', 2);
});
