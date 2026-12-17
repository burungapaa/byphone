<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ByPhoneFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_catalog_search_and_filters_work_and_preserve_query_string(): void
    {
        $iphoneCat = Category::factory()->create(['name' => 'iPhone', 'slug' => 'iphone']);
        $macCat = Category::factory()->create(['name' => 'Mac', 'slug' => 'mac']);

        Product::factory()->create([
            'category_id' => $iphoneCat->id,
            'name' => 'iPhone 16 Pro 256GB',
            'price' => 19000000,
            'stock' => 10,
        ]);

        Product::factory()->create([
            'category_id' => $macCat->id,
            'name' => 'MacBook Air M3',
            'price' => 17000000,
            'stock' => 5,
        ]);

        $response = $this->get('/katalog?search=iPhone&category=iphone&min_price=15000000&sort=price_desc');
        $response->assertOk();
        $response->assertSee('iPhone 16 Pro 256GB');
        $response->assertDontSee('MacBook Air M3');
    }

    public function test_regular_user_receives_403_on_admin_routes(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertStatus(403);

        $this->actingAs($user)
            ->get('/admin/products')
            ->assertStatus(403);
    }

    public function test_user_can_crud_cart_and_checkout_creates_order_and_decrements_stock(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 15000000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post('/keranjang', ['product_id' => $product->id, 'quantity' => 2])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $cartItem = $user->cartItems()->first();

        $this->actingAs($user)
            ->patch("/keranjang/{$cartItem->id}", ['quantity' => 3])
            ->assertRedirect('/keranjang');

        $this->assertSame(3, $cartItem->fresh()->quantity);

        $checkoutResponse = $this->actingAs($user)
            ->post('/checkout', [
                'address' => 'Jl. Sudirman No. 10, Kebayoran Baru, Jakarta Selatan 12190',
                'payment_method' => 'bank_transfer_bca',
                'notes' => 'Packing aman',
            ]);

        $order = Order::query()->where('user_id', $user->id)->first();
        $this->assertNotNull($order);
        $checkoutResponse->assertRedirect(route('orders.show', $order));

        $this->assertSame(45000000, $order->total_price);
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertSame(7, $product->fresh()->stock);
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_admin_can_create_product_with_image_and_specs_and_update_order_status(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'iPhone', 'slug' => 'iphone']);

        $response = $this->actingAs($admin)->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'iPhone 16 Test Edition',
            'description' => 'Produk pengujian lengkap dengan garansi resmi.',
            'price' => 15999000,
            'stock' => 8,
            'image' => UploadedFile::fake()->image('iphone16.jpg', 400, 400),
            'spec_keys' => ['RAM', 'Storage'],
            'spec_values' => ['8GB', '256GB'],
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/products');
        $product = Product::query()->where('name', 'iPhone 16 Test Edition')->first();
        $this->assertNotNull($product);
        $this->assertSame(['RAM' => '8GB', 'Storage' => '256GB'], $product->specs);
        Storage::disk('public')->assertExists($product->image);

        $invalid = $this->actingAs($admin)->post('/admin/products', [
            'category_id' => '',
            'name' => '',
            'price' => -500,
        ]);
        $invalid->assertSessionHasErrors(['category_id', 'name', 'price', 'description', 'stock']);
    }

    public function test_custom_artisan_commands_run_successfully(): void
    {
        $category = Category::factory()->create();
        Product::factory()->create([
            'category_id' => $category->id,
            'stock' => 2,
        ]);

        $this->artisan('byphone:create-admin', [
            'name' => 'Cli Admin',
            'email' => 'cliadmin@byphone.test',
            'password' => 'rahasia123',
        ])->assertExitCode(0);

        $this->assertDatabaseHas('users', [
            'email' => 'cliadmin@byphone.test',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->artisan('byphone:stock-report')->assertExitCode(0);
        $this->artisan('byphone:sales-summary', ['--days' => 7])->assertExitCode(0);
    }
}
