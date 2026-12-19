<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MerchantProductTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::firstOrCreate(['name' => $roleName]);

        return User::factory()->create(['role_id' => $role->id]);
    }

    private function fakePng(string $filename): UploadedFile
    {
        $pngBytes = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=',
            true,
        );

        return UploadedFile::fake()->createWithContent($filename, (string) $pngBytes);
    }

    public function test_non_merchants_cannot_access_merchant_product_routes(): void
    {
        $customer = $this->createUserWithRole('Customer');
        $superAdmin = $this->createUserWithRole('Super Admin');

        $this->get('/merchant/products')->assertRedirect('/login');
        $this->actingAs($customer)->get('/merchant/products')->assertForbidden();
        $this->actingAs($superAdmin)->get('/merchant/products')->assertForbidden();
    }

    public function test_merchant_can_create_product_with_multiple_images(): void
    {
        Storage::fake('public');

        $merchant = $this->createUserWithRole('Merchant');
        $category = Category::factory()->create(['name' => 'Electronics', 'slug' => 'electronics']);

        $response = $this->actingAs($merchant)->post('/merchant/products', [
            'name' => 'Wireless Headphones',
            'category_id' => $category->id,
            'sku' => 'WH-101',
            'description' => 'Studio quality wireless audio.',
            'price' => '2499.00',
            'compare_price' => '2999.00',
            'stock' => 25,
            'status' => 'active',
            'primary_index' => 1,
            'images' => [
                $this->fakePng('front.png'),
                $this->fakePng('side.png'),
                $this->fakePng('box.png'),
            ],
        ]);

        $response->assertRedirect('/merchant/products');

        $product = Product::where('sku', 'WH-101')->firstOrFail();

        $this->assertSame($merchant->id, $product->merchant_id);
        $this->assertSame($category->id, $product->category_id);
        $this->assertCount(3, $product->images);

        $primaryImages = $product->images->where('is_primary', true);
        $this->assertCount(1, $primaryImages);
        $this->assertSame(1, $primaryImages->first()->sort_order);

        foreach ($product->images as $image) {
            Storage::disk('public')->assertExists($image->image_path);
        }
    }

    public function test_product_creation_validates_required_fields_and_image_types(): void
    {
        $merchant = $this->createUserWithRole('Merchant');

        $response = $this->actingAs($merchant)->post('/merchant/products', [
            'name' => '',
            'price' => -10,
            'stock' => -1,
            'status' => 'invalid',
            'images' => [
                UploadedFile::fake()->create('malware.txt', 10, 'text/plain'),
            ],
        ]);

        $response->assertSessionHasErrors(['name', 'price', 'stock', 'status', 'images.0']);
    }

    public function test_merchant_can_update_product_manage_images_and_delete_product(): void
    {
        Storage::fake('public');

        $merchant = $this->createUserWithRole('Merchant');
        $category = Category::factory()->create(['name' => 'Accessories', 'slug' => 'accessories']);

        $this->actingAs($merchant)->post('/merchant/products', [
            'name' => 'Leather Wallet',
            'category_id' => $category->id,
            'sku' => 'LW-200',
            'price' => '799.00',
            'stock' => 15,
            'status' => 'active',
            'images' => [
                $this->fakePng('wallet-1.png'),
                $this->fakePng('wallet-2.png'),
            ],
        ])->assertRedirect('/merchant/products');

        $product = Product::where('sku', 'LW-200')->with('images')->firstOrFail();
        $firstImage = $product->images->firstWhere('sort_order', 0);
        $secondImage = $product->images->firstWhere('sort_order', 1);

        $this->actingAs($merchant)->patch("/merchant/products/{$product->id}", [
            'name' => 'Premium Leather Wallet',
            'category_id' => $category->id,
            'sku' => 'LW-200',
            'description' => 'Updated full-grain leather.',
            'price' => '899.00',
            'stock' => 20,
            'status' => 'active',
            'remove_images' => [$firstImage->id],
            'primary_image_id' => $secondImage->id,
            'images' => [
                $this->fakePng('wallet-3.png'),
            ],
        ])->assertRedirect('/merchant/products');

        $product->refresh()->load('images');

        $this->assertSame('Premium Leather Wallet', $product->name);
        $this->assertCount(2, $product->images);
        $this->assertTrue((bool) $secondImage->fresh()->is_primary);
        Storage::disk('public')->assertMissing($firstImage->image_path);

        $remainingPaths = $product->images->pluck('image_path')->all();

        $this->actingAs($merchant)
            ->delete("/merchant/products/{$product->id}")
            ->assertRedirect('/merchant/products');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseCount('product_images', 0);

        foreach ($remainingPaths as $path) {
            Storage::disk('public')->assertMissing($path);
        }
    }

    public function test_merchant_cannot_edit_or_delete_another_merchants_product(): void
    {
        $owner = $this->createUserWithRole('Merchant');
        $otherMerchant = $this->createUserWithRole('Merchant');
        $product = Product::factory()->create(['merchant_id' => $owner->id]);

        $this->actingAs($otherMerchant)
            ->get("/merchant/products/{$product->id}/edit")
            ->assertNotFound();

        $this->actingAs($otherMerchant)
            ->patch("/merchant/products/{$product->id}", [
                'name' => 'Hijacked',
                'price' => '10.00',
                'stock' => 1,
                'status' => 'active',
            ])
            ->assertNotFound();

        $this->actingAs($otherMerchant)
            ->delete("/merchant/products/{$product->id}")
            ->assertNotFound();

        $this->assertDatabaseHas('products', ['id' => $product->id, 'merchant_id' => $owner->id]);
    }
}
