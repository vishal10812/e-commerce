<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMerchantProductRequest;
use App\Http\Requests\UpdateMerchantProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MerchantProductController extends Controller
{
    public function dashboard(Request $request): View
    {
        $merchant = $request->user();

        $baseQuery = Product::query()->forMerchant($merchant);

        $totalProducts = (clone $baseQuery)->count();
        $activeProducts = (clone $baseQuery)->active()->count();
        $outOfStockProducts = (clone $baseQuery)->where('stock', 0)->count();
        $totalImages = ProductImage::query()
            ->whereHas('product', function ($query) use ($merchant): void {
                $query->where('merchant_id', $merchant->id);
            })
            ->count();

        $recentProducts = (clone $baseQuery)
            ->with(['category', 'primaryImage'])
            ->withCount('images')
            ->latest()
            ->take(5)
            ->get();

        return view('merchant.dashboard', [
            'totalProducts' => $totalProducts,
            'activeProducts' => $activeProducts,
            'outOfStockProducts' => $outOfStockProducts,
            'totalImages' => $totalImages,
            'recentProducts' => $recentProducts,
        ]);
    }

    public function index(Request $request): View
    {
        $merchant = $request->user();

        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category');
        $status = $request->query('status');

        $products = Product::query()
            ->forMerchant($merchant)
            ->with(['category', 'primaryImage'])
            ->withCount('images')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($categoryId !== null && $categoryId !== '', function ($query) use ($categoryId): void {
                $query->where('category_id', (int) $categoryId);
            })
            ->when(in_array($status, ['active', 'inactive'], true), function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::query()->active()->orderBy('name')->get();

        return view('merchant.products.index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'category' => $categoryId,
                'status' => $status,
            ],
        ]);
    }

    public function create(): View
    {
        $categories = Category::query()->active()->orderBy('name')->get();

        return view('merchant.products.create', [
            'categories' => $categories,
        ]);
    }

    public function store(StoreMerchantProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $merchant = $request->user();
        $uploadedFiles = $request->file('images', []);
        $primaryIndex = (int) ($validated['primary_index'] ?? 0);

        DB::transaction(function () use ($validated, $merchant, $uploadedFiles, $primaryIndex): void {
            $product = Product::create([
                'merchant_id' => $merchant->id,
                'category_id' => $validated['category_id'] ?? null,
                'name' => $validated['name'],
                'slug' => $this->generateUniqueSlug($validated['name']),
                'sku' => $validated['sku'] ?? null,
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'compare_price' => $validated['compare_price'] ?? null,
                'stock' => $validated['stock'],
                'status' => $validated['status'],
            ]);

            if (! empty($uploadedFiles)) {
                $effectivePrimary = array_key_exists($primaryIndex, $uploadedFiles) ? $primaryIndex : 0;

                foreach ($uploadedFiles as $index => $file) {
                    $path = $file->store('products', 'public');

                    $product->images()->create([
                        'image_path' => $path,
                        'is_primary' => $index === $effectivePrimary,
                        'sort_order' => $index,
                    ]);
                }
            }
        });

        return redirect()->route('merchant.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(Request $request, Product $product): View
    {
        $this->ensureOwnedByMerchant($request->user(), $product);

        $product->load('images');
        $categories = Category::query()->active()->orderBy('name')->get();

        return view('merchant.products.edit', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    public function update(UpdateMerchantProductRequest $request, Product $product): RedirectResponse
    {
        $this->ensureOwnedByMerchant($request->user(), $product);

        $validated = $request->validated();
        $uploadedFiles = $request->file('images', []);
        $removeImageIds = array_map('intval', $validated['remove_images'] ?? []);
        $primaryImageId = isset($validated['primary_image_id']) ? (int) $validated['primary_image_id'] : null;
        $pathsToDelete = [];

        DB::transaction(function () use ($validated, $product, $uploadedFiles, $removeImageIds, $primaryImageId, &$pathsToDelete): void {
            $slug = $product->name !== $validated['name']
                ? $this->generateUniqueSlug($validated['name'], $product->id)
                : $product->slug;

            $product->update([
                'category_id' => $validated['category_id'] ?? null,
                'name' => $validated['name'],
                'slug' => $slug,
                'sku' => $validated['sku'] ?? null,
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'compare_price' => $validated['compare_price'] ?? null,
                'stock' => $validated['stock'],
                'status' => $validated['status'],
            ]);

            if (! empty($removeImageIds)) {
                $imagesToRemove = $product->images()
                    ->whereIn('id', $removeImageIds)
                    ->get();

                foreach ($imagesToRemove as $image) {
                    $pathsToDelete[] = $image->image_path;
                    $image->delete();
                }
            }

            $nextSortOrder = ((int) $product->images()->max('sort_order')) + 1;

            foreach ($uploadedFiles as $file) {
                $path = $file->store('products', 'public');

                $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => false,
                    'sort_order' => $nextSortOrder++,
                ]);
            }

            $remainingImages = $product->images()->get();

            if ($remainingImages->isNotEmpty()) {
                $targetPrimary = $primaryImageId
                    ? $remainingImages->firstWhere('id', $primaryImageId)
                    : null;

                if (! $targetPrimary) {
                    $targetPrimary = $remainingImages->firstWhere('is_primary', true) ?? $remainingImages->first();
                }

                $product->images()->update(['is_primary' => false]);
                $targetPrimary->update(['is_primary' => true]);
            }
        });

        foreach ($pathsToDelete as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()->route('merchant.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $this->ensureOwnedByMerchant($request->user(), $product);

        $imagePaths = $product->images()->pluck('image_path')->all();

        DB::transaction(function () use ($product): void {
            $product->delete();
        });

        foreach ($imagePaths as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()->route('merchant.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    private function ensureOwnedByMerchant(User $merchant, Product $product): void
    {
        if ($product->merchant_id !== $merchant->id) {
            abort(404);
        }
    }

    private function generateUniqueSlug(string $name, ?int $ignoreProductId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'product';
        $slug = $baseSlug;
        $counter = 1;

        while (
            Product::query()
                ->where('slug', $slug)
                ->when($ignoreProductId !== null, function ($query) use ($ignoreProductId): void {
                    $query->where('id', '!=', $ignoreProductId);
                })
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
