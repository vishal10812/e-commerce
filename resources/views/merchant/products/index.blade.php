@extends('layouts.app')

@section('title', 'My Products')
@section('workspace_label', 'Merchant Catalog')

@push('styles')
<style>
    .page-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .page-bar h1 {
        margin: 0 0 4px;
        font-size: 25px;
        letter-spacing: -0.025em;
    }

    .page-bar p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border: 0;
        border-radius: 10px;
        background: linear-gradient(135deg, #ff7a18, #f95e07);
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(249, 115, 22, 0.25);
    }

    .filters-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 18px;
    }

    .filters-form input,
    .filters-form select {
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        font-size: 13.5px;
        background: #fff;
    }

    .filters-form input {
        flex: 1;
        min-width: 210px;
    }

    .btn-filter {
        padding: 9px 15px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: var(--text);
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-reset {
        padding: 9px 13px;
        border-radius: 9px;
        border: 1px solid var(--border);
        background: #fff;
        color: var(--muted);
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
    }

    .table-wrap {
        overflow-x: auto;
        border: 1px solid var(--border);
        border-radius: 12px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }

    th {
        text-align: left;
        padding: 11px 14px;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--muted);
        background: #f8fafc;
        border-bottom: 1px solid var(--border);
    }

    td {
        padding: 13px 14px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    tbody tr:last-child td {
        border-bottom: 0;
    }

    tbody tr:hover {
        background: #f8fafc;
    }

    .prod-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .prod-thumb {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid var(--border);
        flex-shrink: 0;
    }

    .prod-thumb-empty {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        border: 1px dashed #cbd5e1;
        background: #f8fafc;
        color: #94a3b8;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .prod-meta strong {
        display: block;
        color: var(--text);
    }

    .prod-meta span {
        display: block;
        font-size: 12px;
        color: var(--muted);
    }

    .price-compare {
        display: block;
        font-size: 12px;
        color: var(--muted);
        text-decoration: line-through;
    }

    .actions {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
    }

    .btn-sm {
        padding: 6px 11px;
        font-size: 12.5px;
        font-weight: 600;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: var(--text);
        text-decoration: none;
        cursor: pointer;
    }

    .btn-sm:hover {
        background: #f8fafc;
    }

    .btn-sm-danger {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .btn-sm-danger:hover {
        background: #fee2e2;
    }

    .pagination-wrap {
        margin-top: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 13px;
        color: var(--muted);
    }

    .pager-links {
        display: flex;
        gap: 6px;
    }

    .pager-links a,
    .pager-links span {
        padding: 6px 11px;
        border-radius: 8px;
        border: 1px solid var(--border);
        text-decoration: none;
        color: var(--text);
        background: #fff;
        font-weight: 600;
    }

    .pager-links span.active {
        background: var(--primary);
        color: #fff;
        border-color: var(--primary);
    }
</style>
@endpush

@section('content')
<div class="page-bar">
    <div>
        <h1>My Products</h1>
        <p>Add, edit, or delete products in your Merchant catalog.</p>
    </div>
    <a href="{{ route('merchant.products.create') }}" class="btn-primary">+ Add Product</a>
</div>

<section class="card">
    <form method="GET" action="{{ route('merchant.products.index') }}" class="filters-form">
        <input type="search"
               name="search"
               value="{{ $filters['search'] }}"
               placeholder="Search by product name or SKU...">

        <select name="category" aria-label="Filter by category">
            <option value="">All Categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ (string) $filters['category'] === (string) $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select name="status" aria-label="Filter by status">
            <option value="">All Statuses</option>
            <option value="active" {{ $filters['status'] === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ $filters['status'] === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>

        <button type="submit" class="btn-filter">Filter</button>
        @if ($filters['search'] !== '' || $filters['category'] || $filters['status'])
            <a href="{{ route('merchant.products.index') }}" class="btn-reset">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Images</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            <div class="prod-cell">
                                @if ($product->primaryImage)
                                    <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                         alt="{{ $product->name }}"
                                         class="prod-thumb">
                                @else
                                    <span class="prod-thumb-empty">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                    </span>
                                @endif
                                <div class="prod-meta">
                                    <strong>{{ $product->name }}</strong>
                                    <span>{{ $product->sku ? 'SKU: ' . $product->sku : 'No SKU' }}</span>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->category?->name ?? 'Uncategorized' }}</td>
                        <td>
                            <strong>&#8377;{{ number_format((float) $product->price, 2) }}</strong>
                            @if ($product->compare_price)
                                <span class="price-compare">&#8377;{{ number_format((float) $product->compare_price, 2) }}</span>
                            @endif
                        </td>
                        <td>{{ $product->stock }}</td>
                        <td>{{ $product->images_count }}</td>
                        <td>
                            <span class="badge {{ $product->status === 'active' ? 'badge-active' : 'badge-inactive' }}">
                                {{ ucfirst($product->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('merchant.products.edit', $product) }}" class="btn-sm">Edit</a>

                                <form action="{{ route('merchant.products.destroy', $product) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this product and all of its images?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-sm-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:var(--muted);padding:34px;">
                            No products found. Click <strong>+ Add Product</strong> to publish your first item.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($products->hasPages())
        <div class="pagination-wrap">
            <span>Showing {{ $products->firstItem() }}&ndash;{{ $products->lastItem() }} of {{ $products->total() }} products</span>
            <div class="pager-links">
                @if ($products->onFirstPage())
                    <span>Prev</span>
                @else
                    <a href="{{ $products->previousPageUrl() }}">Prev</a>
                @endif

                <span class="active">{{ $products->currentPage() }}</span>

                @if ($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}">Next</a>
                @else
                    <span>Next</span>
                @endif
            </div>
        </div>
    @endif
</section>
@endsection
