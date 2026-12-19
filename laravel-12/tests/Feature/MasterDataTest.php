<?php

use App\Models\Category;
use App\Models\Member;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

test('master data pages render with working navigation links', function (string $routeName, string $heading) {
    $response = $this->get(route($routeName));

    $response
        ->assertOk()
        ->assertSee($heading)
        ->assertSee(route('members.index'), false)
        ->assertSee(route('categories.index'), false)
        ->assertSee(route('products.index'), false)
        ->assertSee(route('users.index'), false);
})->with([
    'members' => ['members.index', 'Members'],
    'categories' => ['categories.index', 'Categories'],
    'products' => ['products.index', 'Products'],
    'users' => ['users.index', 'Users'],
]);

test('products api returns products with category names', function () {
    $category = Category::factory()->create(['name' => 'Elektronik']);
    $product = Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Keyboard Mechanical',
        'price' => 450000,
        'stock' => 12,
    ]);

    $response = $this->getJson(route('products.api'));

    $response
        ->assertOk()
        ->assertJsonFragment([
            'id' => $product->id,
            'name' => 'Keyboard Mechanical',
            'category_name' => 'Elektronik',
            'price' => 450000,
            'stock' => 12,
        ]);
});

test('can create, update, and delete a product with optional image', function () {
    Storage::fake('public');
    $category = Category::factory()->create(['name' => 'Makanan']);
    $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
    $image = UploadedFile::fake()->createWithContent('nasi-goreng.png', $tinyPng);

    $storeResponse = $this->post(route('products.store'), [
        'category_id' => $category->id,
        'name' => 'Nasi Goreng Spesial',
        'description' => 'Nasi goreng lengkap dengan telur.',
        'price' => 25000,
        'stock' => 30,
        'image' => $image,
    ]);

    $storeResponse->assertRedirect(route('products.index'));

    $product = Product::query()->where('name', 'Nasi Goreng Spesial')->firstOrFail();
    expect($product->category_id)->toBe($category->id);
    expect($product->price)->toBe(25000);
    expect($product->stock)->toBe(30);
    Storage::disk('public')->assertExists($product->image);

    $oldImage = $product->image;
    $newImage = UploadedFile::fake()->createWithContent('nasi-goreng-baru.png', $tinyPng);

    $updateResponse = $this->put(route('products.update', $product), [
        'category_id' => $category->id,
        'name' => 'Nasi Goreng Seafood',
        'description' => 'Ditambah udang dan cumi.',
        'price' => 32000,
        'stock' => 15,
        'image' => $newImage,
    ]);

    $updateResponse->assertRedirect(route('products.index'));
    $product->refresh();
    expect($product->name)->toBe('Nasi Goreng Seafood');
    expect($product->price)->toBe(32000);
    Storage::disk('public')->assertMissing($oldImage);
    Storage::disk('public')->assertExists($product->image);

    $currentImage = $product->image;

    $deleteResponse = $this->deleteJson(route('products.destroy', $product));

    $deleteResponse->assertOk();
    $this->assertModelMissing($product);
    Storage::disk('public')->assertMissing($currentImage);
});

test('can create a product without uploading an image', function () {
    $response = $this->post(route('products.store'), [
        'name' => 'Teh Botol',
        'description' => 'Minuman teh kemasan dingin.',
        'price' => 6000,
        'stock' => 50,
    ]);

    $response->assertRedirect(route('products.index'));
    $this->assertDatabaseHas('products', [
        'name' => 'Teh Botol',
        'image' => null,
        'price' => 6000,
        'stock' => 50,
    ]);
});

test('product store validates required fields', function () {
    $response = $this->post(route('products.store'), []);

    $response->assertSessionHasErrors(['name', 'description', 'price', 'stock']);
    $this->assertDatabaseCount('products', 0);
});

test('can create, list via api, update, and delete a category', function () {
    $storeResponse = $this->post(route('categories.store'), [
        'name' => 'Minuman Dingin',
        'description' => 'Aneka minuman segar',
        'is_active' => '1',
    ]);

    $storeResponse->assertRedirect(route('categories.index'));

    $category = Category::query()->where('name', 'Minuman Dingin')->firstOrFail();
    expect($category->slug)->toBe('minuman-dingin');
    expect($category->is_active)->toBeTrue();

    Product::factory()->count(2)->create(['category_id' => $category->id]);

    $this->getJson(route('categories.api'))
        ->assertOk()
        ->assertJsonFragment([
            'id' => $category->id,
            'name' => 'Minuman Dingin',
            'products_count' => 2,
        ]);

    $updateResponse = $this->put(route('categories.update', $category), [
        'name' => 'Minuman Segar',
        'description' => 'Updated description',
        'is_active' => '0',
    ]);

    $updateResponse->assertRedirect(route('categories.index'));
    $category->refresh();
    expect($category->name)->toBe('Minuman Segar');
    expect($category->slug)->toBe('minuman-segar');
    expect($category->is_active)->toBeFalse();

    $this->deleteJson(route('categories.destroy', $category))->assertOk();
    $this->assertModelMissing($category);
});

test('category store rejects duplicate name', function () {
    Category::factory()->create(['name' => 'Snack', 'slug' => 'snack']);

    $response = $this->post(route('categories.store'), [
        'name' => 'Snack',
    ]);

    $response->assertSessionHasErrors(['name']);
    $this->assertDatabaseCount('categories', 1);
});

test('can create member with auto-generated code, update, and delete', function () {
    $storeResponse = $this->post(route('members.store'), [
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'phone' => '081234567890',
        'address' => 'Jl. Merdeka No. 1',
        'status' => 'Active',
        'points' => 100,
    ]);

    $storeResponse->assertRedirect(route('members.index'));

    $member = Member::query()->where('email', 'budi@example.com')->firstOrFail();
    expect($member->member_code)->toStartWith('MBR-');
    expect($member->points)->toBe(100);

    $this->getJson(route('members.api'))
        ->assertOk()
        ->assertJsonFragment([
            'id' => $member->id,
            'name' => 'Budi Santoso',
            'status' => 'Active',
        ]);

    $updateResponse = $this->put(route('members.update', $member), [
        'member_code' => $member->member_code,
        'name' => 'Budi Hartono',
        'email' => 'budi@example.com',
        'phone' => '081234567899',
        'address' => 'Jl. Sudirman No. 2',
        'status' => 'Inactive',
        'points' => 250,
    ]);

    $updateResponse->assertRedirect(route('members.index'));
    $member->refresh();
    expect($member->name)->toBe('Budi Hartono');
    expect($member->status)->toBe('Inactive');
    expect($member->points)->toBe(250);

    $this->deleteJson(route('members.destroy', $member))->assertOk();
    $this->assertModelMissing($member);
});

test('member store validates required fields and status', function () {
    $response = $this->post(route('members.store'), [
        'status' => 'Unknown',
    ]);

    $response->assertSessionHasErrors(['name', 'phone', 'status']);
    $this->assertDatabaseCount('members', 0);
});

test('can create user, update without changing password, and delete another user', function () {
    $storeResponse = $this->post(route('users.store'), [
        'name' => 'Siti Aminah',
        'email' => 'siti@ziemarket.test',
        'password' => 'secret1234',
        'password_confirmation' => 'secret1234',
    ]);

    $storeResponse->assertRedirect(route('users.index'));

    $user = User::query()->where('email', 'siti@ziemarket.test')->firstOrFail();
    expect(Hash::check('secret1234', $user->password))->toBeTrue();

    $apiResponse = $this->getJson(route('users.api'));
    $apiResponse
        ->assertOk()
        ->assertJsonFragment([
            'id' => $user->id,
            'name' => 'Siti Aminah',
            'email' => 'siti@ziemarket.test',
        ])
        ->assertJsonMissing(['password' => $user->password]);

    $updateResponse = $this->put(route('users.update', $user), [
        'name' => 'Siti Rahma',
        'email' => 'siti@ziemarket.test',
        'password' => '',
        'password_confirmation' => '',
    ]);

    $updateResponse->assertRedirect(route('users.index'));
    $user->refresh();
    expect($user->name)->toBe('Siti Rahma');
    expect(Hash::check('secret1234', $user->password))->toBeTrue();

    $this->deleteJson(route('users.destroy', $user))->assertOk();
    $this->assertModelMissing($user);
});

test('authenticated user cannot delete themselves via master data users', function () {
    $currentUser = User::factory()->create();
    $this->actingAs($currentUser);

    $response = $this->deleteJson(route('users.destroy', $currentUser));

    $response->assertUnprocessable();
    $this->assertModelExists($currentUser);
});

test('user store validates required fields and password confirmation', function () {
    $response = $this->post(route('users.store'), [
        'name' => '',
        'email' => 'not-an-email',
        'password' => 'short',
        'password_confirmation' => 'different',
    ]);

    $response->assertSessionHasErrors(['name', 'email', 'password']);
    $this->assertDatabaseCount('users', 0);
});
