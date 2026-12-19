<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerProductController extends Controller
{
    public function dashboard(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category');
        $sort = (string) $request->query('sort', 'latest');
        $categoryId = $categoryId !== null && $categoryId !== '' ? (int) $categoryId : null;

        $products = Product::query()
            ->active()
            ->where('stock', '>', 0)
            ->with(['category', 'primaryImage', 'merchant'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($categoryId !== null && $categoryId !== '', function ($query) use ($categoryId): void {
                $query->where('category_id', (int) $categoryId);
            })
            ->when($sort === 'price_low', function ($query): void {
                $query->orderBy('price');
            })
            ->when($sort === 'price_high', function ($query): void {
                $query->orderByDesc('price');
            })
            ->when($sort === 'name', function ($query): void {
                $query->orderBy('name');
            })
            ->when(! in_array($sort, ['price_low', 'price_high', 'name'], true), function ($query): void {
                $query->latest();
            })
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()
            ->active()
            ->orderBy('name')
            ->get();

        return view('customer.dashboard', [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'category' => $categoryId,
                'sort' => $sort,
            ],
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless(
            $product->status === 'active' && $product->stock > 0,
            404,
        );

        $product->load(['category', 'images', 'merchant']);

        $relatedProducts = Product::query()
            ->active()
            ->where('stock', '>', 0)
            ->where('id', '!=', $product->id)
            ->when($product->category_id, function ($query) use ($product): void {
                $query->where('category_id', $product->category_id);
            })
            ->with(['category', 'primaryImage'])
            ->latest()
            ->take(4)
            ->get();

        return view('customer.product-show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
