<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerProductTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::firstOrCreate(['name' => $roleName]);

        return User::factory()->create(['role_id' => $role->id]);
    }

    public function test_customer_dashboard_lists_only_active_in_stock_products(): void
    {
        $customer = $this->createUserWithRole('Customer');
        $merchant = $this->createUserWithRole('Merchant');
        $category = Category::factory()->create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'status' => 'active',
        ]);

        $visibleProduct = Product::factory()->create([
            'merchant_id' => $merchant->id,
            'category_id' => $category->id,
            'name' => 'Wireless Speaker',
            'status' => 'active',
            'stock' => 10,
        ]);
        Product::factory()->create([
            'merchant_id' => $merchant->id,
            'category_id' => $category->id,
            'name' => 'Inactive Camera',
            'status' => 'inactive',
            'stock' => 10,
        ]);
        Product::factory()->create([
            'merchant_id' => $merchant->id,
            'category_id' => $category->id,
            'name' => 'Out of Stock Keyboard',
            'status' => 'active',
            'stock' => 0,
        ]);

        $response = $this->actingAs($customer)->get('/customer/dashboard');

        $response->assertOk();
        $response->assertViewIs('customer.dashboard');
        $response->assertSee('Wireless Speaker');
        $response->assertDontSee('Inactive Camera');
        $response->assertDontSee('Out of Stock Keyboard');
        $response->assertViewHas('products', function ($products) use ($visibleProduct): bool {
            return $products->count() === 1
                && $products->first()->is($visibleProduct);
        });
    }

    public function test_customer_can_search_and_filter_products_by_category(): void
    {
        $customer = $this->createUserWithRole('Customer');
        $merchant = $this->createUserWithRole('Merchant');
        $electronics = Category::factory()->create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'status' => 'active',
        ]);
        $books = Category::factory()->create([
            'name' => 'Books',
            'slug' => 'books',
            'status' => 'active',
        ]);

        Product::factory()->create([
            'merchant_id' => $merchant->id,
            'category_id' => $electronics->id,
            'name' => 'Smartphone',
            'status' => 'active',
            'stock' => 5,
        ]);
        Product::factory()->create([
            'merchant_id' => $merchant->id,
            'category_id' => $books->id,
            'name' => 'Laravel Guide',
            'status' => 'active',
            'stock' => 5,
        ]);

        $response = $this->actingAs($customer)->get('/customer/dashboard?search=phone&category='.$electronics->id);

        $response->assertOk();
        $response->assertSee('Smartphone');
        $response->assertDontSee('Laravel Guide');
    }

    public function test_non_customer_cannot_open_customer_dashboard(): void
    {
        $merchant = $this->createUserWithRole('Merchant');

        $this->actingAs($merchant)
            ->get('/customer/dashboard')
            ->assertForbidden();
    }

    public function test_customer_can_open_active_in_stock_product_details(): void
    {
        $customer = $this->createUserWithRole('Customer');
        $merchant = $this->createUserWithRole('Merchant');
        $category = Category::factory()->create(['status' => 'active']);
        $product = Product::factory()->create([
            'merchant_id' => $merchant->id,
            'category_id' => $category->id,
            'name' => 'Premium Headphones',
            'status' => 'active',
            'stock' => 8,
        ]);

        $response = $this->actingAs($customer)->get('/customer/products/'.$product->id);

        $response->assertOk();
        $response->assertViewIs('customer.product-show');
        $response->assertSee('Premium Headphones');
        $response->assertSee('8 in stock');
    }

    public function test_customer_cannot_open_hidden_product_details(): void
    {
        $customer = $this->createUserWithRole('Customer');
        $merchant = $this->createUserWithRole('Merchant');
        $inactiveProduct = Product::factory()->create([
            'merchant_id' => $merchant->id,
            'status' => 'inactive',
            'stock' => 5,
        ]);
        $outOfStockProduct = Product::factory()->create([
            'merchant_id' => $merchant->id,
            'status' => 'active',
            'stock' => 0,
        ]);

        $this->actingAs($customer)
            ->get('/customer/products/'.$inactiveProduct->id)
            ->assertNotFound();

        $this->actingAs($customer)
            ->get('/customer/products/'.$outOfStockProduct->id)
            ->assertNotFound();
    }
}
