<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function createCustomer(): User
    {
        $role = Role::firstOrCreate(['name' => 'Customer']);

        return User::factory()->create(['role_id' => $role->id]);
    }

    private function createActiveProduct(User $merchant): Product
    {
        $category = Category::factory()->create(['status' => 'active']);

        return Product::factory()->create([
            'merchant_id' => $merchant->id,
            'category_id' => $category->id,
            'status' => 'active',
            'stock' => 10,
            'price' => 599,
        ]);
    }

    public function test_customer_can_add_update_and_remove_cart_item(): void
    {
        $customer = $this->createCustomer();
        $merchantRole = Role::firstOrCreate(['name' => 'Merchant']);
        $merchant = User::factory()->create(['role_id' => $merchantRole->id]);
        $product = $this->createActiveProduct($merchant);

        $this->actingAs($customer)
            ->post('/customer/cart/products/'.$product->id, ['quantity' => 2])
            ->assertRedirect()
            ->assertSessionHas('success');

        $cartItem = $customer->cart()->firstOrFail()->items()->firstOrFail();
        $this->assertSame(2, $cartItem->quantity);
        $this->assertSame('599.00', $cartItem->unit_price);

        $this->actingAs($customer)
            ->patch('/customer/cart/items/'.$cartItem->id, ['quantity' => 3])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(3, $cartItem->fresh()->quantity);

        $this->actingAs($customer)
            ->delete('/customer/cart/items/'.$cartItem->id)
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('cart_items', ['id' => $cartItem->id]);
    }

    public function test_cart_cannot_exceed_product_stock(): void
    {
        $customer = $this->createCustomer();
        $merchantRole = Role::firstOrCreate(['name' => 'Merchant']);
        $merchant = User::factory()->create(['role_id' => $merchantRole->id]);
        $product = $this->createActiveProduct($merchant);

        $this->actingAs($customer)
            ->post('/customer/cart/products/'.$product->id, ['quantity' => 11])
            ->assertSessionHasErrors('quantity');

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_customer_cannot_modify_another_customers_cart_item(): void
    {
        $owner = $this->createCustomer();
        $otherCustomer = $this->createCustomer();
        $merchantRole = Role::firstOrCreate(['name' => 'Merchant']);
        $merchant = User::factory()->create(['role_id' => $merchantRole->id]);
        $product = $this->createActiveProduct($merchant);

        $this->actingAs($owner)
            ->post('/customer/cart/products/'.$product->id, ['quantity' => 1]);

        $cartItem = $owner->cart()->firstOrFail()->items()->firstOrFail();

        $this->actingAs($otherCustomer)
            ->patch('/customer/cart/items/'.$cartItem->id, ['quantity' => 2])
            ->assertNotFound();

        $this->actingAs($otherCustomer)
            ->delete('/customer/cart/items/'.$cartItem->id)
            ->assertNotFound();
    }
}
