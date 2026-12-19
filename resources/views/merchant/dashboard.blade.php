@extends('layouts.app')

@section('title', 'Merchant Dashboard')
@section('workspace_label', 'Merchant Workspace')

@push('styles')
<style>
    .hero-banner {
        background: linear-gradient(135deg, #ff7a18 0%, #f95e07 60%, #ea580c 100%);
        color: #fff;
        border-radius: 18px;
        padding: 28px 30px;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        box-shadow: 0 14px 30px rgba(249, 115, 22, 0.22);
    }

    .hero-banner h1 {
        margin: 0 0 6px;
        font-size: 24px;
        letter-spacing: -0.02em;
    }

    .hero-banner p {
        margin: 0;
        color: rgba(255, 255, 255, 0.9);
        font-size: 14.5px;
    }

    .hero-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-hero-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 10px;
        background: #ffffff;
        color: #ea580c;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.12);
    }

    .btn-hero-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #fff;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 600;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .stat-card {
        background: linear-gradient(135deg, #fff6ee 0%, #ffffff 72%);
        border: 1px solid #ffe4cc;
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .stat-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .stat-value {
        margin-top: 6px;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.025em;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .icon-blue { background: linear-gradient(135deg, #ff7a18, #f95e07); color: #ffffff; box-shadow: 0 6px 14px rgba(249, 115, 22, 0.25); }
    .icon-green { background: #dcfce7; color: #16a34a; }
    .icon-amber { background: #fef3c7; color: #d97706; }
    .icon-indigo { background: #fff4eb; color: #ea580c; border: 1px solid #fed7aa; }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 1.5fr 0.9fr;
        gap: 20px;
        align-items: start;
    }

    .card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .card-head h2 {
        margin: 0;
        font-size: 17px;
    }

    .text-link {
        color: var(--primary);
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 600;
    }

    .text-link:hover {
        text-decoration: underline;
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
        padding: 11px 13px;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--muted);
        background: #f8fafc;
        border-bottom: 1px solid var(--border);
    }

    td {
        padding: 12px 13px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    tbody tr:last-child td {
        border-bottom: 0;
    }

    .prod-cell {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .prod-thumb {
        width: 42px;
        height: 42px;
        border-radius: 9px;
        object-fit: cover;
        border: 1px solid var(--border);
        background: #f8fafc;
        flex-shrink: 0;
    }

    .prod-thumb-empty {
        width: 42px;
        height: 42px;
        border-radius: 9px;
        border: 1px dashed #cbd5e1;
        background: #f8fafc;
        color: #94a3b8;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .meta-list {
        margin: 14px 0 0;
        padding: 0;
        list-style: none;
        display: grid;
        gap: 10px;
        font-size: 13.5px;
    }

    .meta-list li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 9px;
        border-bottom: 1px solid #f1f5f9;
        gap: 12px;
    }

    .meta-list li:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .meta-list span {
        color: var(--muted);
    }

    @media (max-width: 1020px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .dashboard-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 520px) {
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<section class="hero-banner">
    <div>
        <h1>Welcome back, {{ auth()->user()->name }}</h1>
        <p>Manage your product catalog, stock levels, and multi-image product galleries.</p>
    </div>
    <div class="hero-actions">
        <a href="{{ route('merchant.products.create') }}" class="btn-hero-primary">+ Add New Product</a>
        <a href="{{ route('merchant.products.index') }}" class="btn-hero-outline">Manage Products</a>
    </div>
</section>

<section class="stats-grid" aria-label="Catalog Metrics">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Products</div>
            <div class="stat-value">{{ $totalProducts }}</div>
        </div>
        <div class="stat-icon icon-blue">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Active Listings</div>
            <div class="stat-value">{{ $activeProducts }}</div>
        </div>
        <div class="stat-icon icon-green">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Out of Stock</div>
            <div class="stat-value">{{ $outOfStockProducts }}</div>
        </div>
        <div class="stat-icon icon-amber">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Gallery Images</div>
            <div class="stat-value">{{ $totalImages }}</div>
        </div>
        <div class="stat-icon icon-indigo">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        </div>
    </div>
</section>

<div class="dashboard-grid">
    <section class="card">
        <div class="card-head">
            <h2>Recent Products</h2>
            <a href="{{ route('merchant.products.index') }}" class="text-link">View All &rarr;</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentProducts as $product)
                        <tr>
                            <td>
                                <div class="prod-cell">
                                    @if ($product->primaryImage)
                                        <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                             alt="{{ $product->name }}"
                                             class="prod-thumb">
                                    @else
                                        <span class="prod-thumb-empty">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                        </span>
                                    @endif
                                    <div>
                                        <strong>{{ $product->name }}</strong>
                                        <div style="font-size:12px;color:var(--muted);">
                                            {{ $product->images_count }} {{ $product->images_count === 1 ? 'image' : 'images' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->category?->name ?? 'Uncategorized' }}</td>
                            <td><strong>&#8377;{{ number_format((float) $product->price, 2) }}</strong></td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <span class="badge {{ $product->status === 'active' ? 'badge-active' : 'badge-inactive' }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:var(--muted);padding:28px;">
                                No products added yet. <a href="{{ route('merchant.products.create') }}" class="text-link">Add your first product</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card">
        <div class="card-head">
            <h2>Merchant Profile</h2>
            <span class="badge {{ auth()->user()->status === 'active' ? 'badge-active' : 'badge-inactive' }}">
                {{ ucfirst(auth()->user()->status) }}
            </span>
        </div>
        <p style="margin:0;color:var(--muted);font-size:13.5px;">Verified seller credentials for this store workspace.</p>
        <ul class="meta-list">
            <li><span>Name</span><strong>{{ auth()->user()->name }}</strong></li>
            <li><span>Email</span><strong>{{ auth()->user()->email }}</strong></li>
            <li><span>Phone</span><strong>{{ auth()->user()->phone ?: 'Not provided' }}</strong></li>
            <li><span>Role</span><strong>{{ auth()->user()->role?->name }}</strong></li>
            <li><span>Member Since</span><strong>{{ auth()->user()->created_at?->format('M d, Y') ?? '—' }}</strong></li>
        </ul>
    </section>
</div>
@endsection
