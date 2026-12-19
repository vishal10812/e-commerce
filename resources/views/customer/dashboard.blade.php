@extends('layouts.customer')

@section('title', 'New Collection')

@push('styles')
<style>
    .hero {
        min-height: 390px;
        display: grid;
        grid-template-columns: 1fr 0.82fr;
        overflow: hidden;
        border-radius: 18px;
        background: linear-gradient(135deg, #fff5ec 0%, #ffe6cf 100%);
        border: 1px solid #fed7aa;
        color: #1e293b;
    }

    .hero-copy {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 52px 58px;
    }

    .eyebrow {
        margin-bottom: 16px;
        color: var(--accent);
        font-size: 11px;
        font-weight: 850;
        letter-spacing: 0.16em;
        text-transform: uppercase;
    }

    .hero h1 {
        max-width: 530px;
        margin: 0;
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(44px, 6vw, 72px);
        line-height: 0.94;
        letter-spacing: -0.055em;
        font-weight: 700;
    }

    .hero p {
        max-width: 470px;
        margin: 20px 0 28px;
        color: #475569;
        font-size: 14.5px;
        line-height: 1.65;
    }

    .hero-actions {
        display: flex;
        gap: 9px;
    }

    .hero-actions a {
        height: 46px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0 18px;
        border-radius: 999px;
        text-decoration: none;
        font-size: 12.5px;
        font-weight: 800;
    }

    .primary-action {
        background: linear-gradient(135deg, #ff7a18, #f95e07);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(249, 115, 22, 0.25);
    }

    .secondary-action {
        border: 1px solid #fdba74;
        background: rgba(255, 255, 255, 0.72);
        color: #c2410c;
    }

    .hero-visual {
        position: relative;
        min-height: 390px;
        overflow: hidden;
        background:
            radial-gradient(circle at 62% 46%, rgba(255, 107, 0, 0.28) 0 14%, transparent 14.5%),
            linear-gradient(135deg, #ffdfb8 0%, #ffb478 100%);
    }

    .hero-visual::before {
        content: "";
        position: absolute;
        width: 310px;
        height: 310px;
        right: -48px;
        bottom: -82px;
        border: 1px solid rgba(32,35,29,0.16);
        border-radius: 50%;
        box-shadow:
            0 0 0 38px rgba(32,35,29,0.04),
            0 0 0 76px rgba(32,35,29,0.035);
    }

    .hero-number {
        position: absolute;
        right: 28px;
        bottom: 22px;
        color: rgba(32,35,29,0.7);
        font-family: Georgia, serif;
        font-size: 56px;
        letter-spacing: -0.08em;
    }

    .category-row {
        display: flex;
        gap: 8px;
        margin: 18px 0 28px;
        overflow-x: auto;
        scrollbar-width: none;
    }

    .category-chip {
        flex: 0 0 auto;
        height: 38px;
        display: inline-flex;
        align-items: center;
        padding: 0 15px;
        border: 1px solid var(--line);
        border-radius: 999px;
        background: #fff;
        color: #5f6058;
        text-decoration: none;
        font-size: 12px;
        font-weight: 750;
    }

    .category-chip.active,
    .category-chip:hover {
        border-color: var(--dark);
        background: var(--dark);
        color: #fff;
    }

    .catalog-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 16px;
    }

    .catalog-heading h2 {
        margin: 0;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 32px;
        line-height: 1;
        letter-spacing: -0.035em;
    }

    .catalog-heading p {
        margin: 7px 0 0;
        color: var(--muted);
        font-size: 12.5px;
    }

    .catalog-toolbar {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .catalog-toolbar select,
    .catalog-toolbar button,
    .reset-filter {
        height: 38px;
        border: 1px solid var(--line);
        border-radius: 999px;
        background: #fff;
        color: var(--ink);
        font-size: 11.5px;
    }

    .catalog-toolbar select {
        min-width: 118px;
        padding: 0 32px 0 12px;
    }

    .catalog-toolbar button {
        padding: 0 15px;
        border-color: var(--dark);
        background: var(--dark);
        color: #fff;
        font-weight: 800;
        cursor: pointer;
    }

    .reset-filter {
        width: 38px;
        display: grid;
        place-items: center;
        text-decoration: none;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .product-card {
        min-width: 0;
        overflow: hidden;
        border-radius: 14px;
        background: #fff;
        border: 1px solid var(--line);
        text-decoration: none;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 34px rgba(23,23,20,0.09);
    }

    .product-media {
        position: relative;
        height: 286px;
        overflow: hidden;
        background: #ededE7;
    }

    .product-media img,
    .product-placeholder {
        width: 100%;
        height: 100%;
    }

    .product-media img {
        display: block;
        object-fit: cover;
    }

    .product-placeholder {
        display: grid;
        place-items: center;
        color: #9d9d93;
        background:
            linear-gradient(145deg, rgba(255,255,255,0.7), transparent),
            #ecece5;
    }

    .discount-badge {
        position: absolute;
        left: 12px;
        top: 12px;
        height: 28px;
        display: inline-flex;
        align-items: center;
        padding: 0 9px;
        border-radius: 999px;
        background: #fff;
        color: var(--ink);
        font-size: 10.5px;
        font-weight: 850;
        box-shadow: 0 4px 12px rgba(23,23,20,0.08);
    }

    .product-body {
        padding: 15px 15px 16px;
    }

    .product-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        color: var(--muted);
        font-size: 10.5px;
    }

    .product-category {
        color: #65675e;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        font-weight: 850;
    }

    .product-body h3 {
        min-height: 42px;
        margin: 8px 0 12px;
        font-size: 15px;
        line-height: 1.35;
        letter-spacing: -0.012em;
    }

    .product-footer {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid #efefe8;
    }

    .price {
        display: block;
        font-size: 17px;
        font-weight: 850;
        line-height: 1;
    }

    .old-price {
        display: block;
        margin-top: 5px;
        color: #9b9b92;
        font-size: 11px;
        text-decoration: line-through;
    }

    .quick-add-button,
    .arrow {
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        display: grid;
        place-items: center;
        border-radius: 50%;
    }

    .quick-add-button {
        border: 0;
        background: var(--accent);
        color: var(--ink);
        cursor: pointer;
    }

    .arrow {
        background: var(--dark);
        color: #fff;
    }

    .product-media-link,
    .product-title-link {
        display: block;
        color: inherit;
        text-decoration: none;
    }

    .footer-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .empty-products {
        grid-column: 1 / -1;
        min-height: 220px;
        display: grid;
        place-items: center;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: #fff;
        color: var(--muted);
        text-align: center;
    }

    .catalog-pagination {
        margin-top: 18px;
    }

    @media (max-width: 980px) {
        .product-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .hero { grid-template-columns: 1.15fr 0.85fr; }
        .hero-copy { padding: 42px 36px; }
    }

    @media (max-width: 760px) {
        .hero { grid-template-columns: 1fr; }
        .hero-visual { display: none; }
        .hero-copy { padding: 38px 24px; }
        .catalog-heading { align-items: stretch; flex-direction: column; }
        .catalog-toolbar { width: 100%; }
        .catalog-toolbar select { flex: 1; }
        .product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 480px) {
        .hero { min-height: 320px; }
        .hero h1 { font-size: 44px; }
        .product-grid { grid-template-columns: 1fr; }
        .product-media { height: 350px; }
    }
</style>
@endpush

@section('content')
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">The new edit · {{ date('Y') }}</span>
        <h1>Designed for everyday.</h1>
        <p>Discover considered products selected for quality, comfort and lasting style.</p>
        <div class="hero-actions">
            <a class="primary-action" href="#collection">
                Shop collection
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
            </a>
            <a class="secondary-action" href="#collection">View latest</a>
        </div>
    </div>
    <div class="hero-visual" aria-hidden="true">
        <span class="hero-number">01</span>
    </div>
</section>

<nav class="category-row" id="categories" aria-label="Categories">
    <a class="category-chip {{ $filters['category'] === null || $filters['category'] === '' ? 'active' : '' }}"
       href="{{ route('customer.dashboard') }}#collection">All</a>
    @foreach ($categories as $category)
        <a class="category-chip {{ (string) $filters['category'] === (string) $category->id ? 'active' : '' }}"
           href="{{ route('customer.dashboard', ['category' => $category->id]) }}#collection">
            {{ $category->name }}
        </a>
    @endforeach
</nav>

<section id="collection">
    <div class="catalog-heading">
        <div>
            <h2>New arrivals</h2>
            <p>{{ $products->total() }} {{ \Illuminate\Support\Str::plural('piece', $products->total()) }} available now</p>
        </div>
        <form class="catalog-toolbar" method="GET" action="{{ route('customer.dashboard') }}#collection">
            <input type="hidden" name="category" value="{{ $filters['category'] }}">
            <select name="sort" aria-label="Sort products">
                <option value="latest" @selected($filters['sort'] === 'latest')>Newest</option>
                <option value="price_low" @selected($filters['sort'] === 'price_low')>Price ↑</option>
                <option value="price_high" @selected($filters['sort'] === 'price_high')>Price ↓</option>
                <option value="name" @selected($filters['sort'] === 'name')>Name</option>
            </select>
            <button type="submit">Sort</button>
            @if ($filters['search'] !== '' || $filters['category'] !== null || $filters['sort'] !== 'latest')
                <a class="reset-filter" href="{{ route('customer.dashboard') }}#collection" title="Reset filters">×</a>
            @endif
        </form>
    </div>

    <div class="product-grid">
        @forelse ($products as $product)
            @php
                $discount = $product->compare_price && (float) $product->compare_price > (float) $product->price
                    ? (int) round((1 - ((float) $product->price / (float) $product->compare_price)) * 100)
                    : 0;
            @endphp
            <article class="product-card">
                <a class="product-media-link" href="{{ route('customer.products.show', $product) }}">
                <div class="product-media">
                    @if ($discount > 0)
                        <span class="discount-badge">{{ $discount }}% off</span>
                    @endif
                    @if ($product->primaryImage)
                        <img src="{{ asset('storage/'.$product->primaryImage->image_path) }}" alt="{{ $product->name }}">
                    @else
                        <div class="product-placeholder" aria-label="No image available">
                            <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.1"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                        </div>
                    @endif
                </div>
                </a>
                <div class="product-body">
                    <div class="product-meta">
                        <span class="product-category">{{ $product->category?->name ?: 'Collection' }}</span>
                        <span>{{ $product->stock }} left</span>
                    </div>
                    <h3><a class="product-title-link" href="{{ route('customer.products.show', $product) }}">{{ $product->name }}</a></h3>
                    <div class="product-footer">
                        <div>
                            <span class="price">₹{{ number_format((float) $product->price, 2) }}</span>
                            @if ($product->compare_price && (float) $product->compare_price > (float) $product->price)
                                <span class="old-price">₹{{ number_format((float) $product->compare_price, 2) }}</span>
                            @endif
                        </div>
                        <div class="footer-actions">
                            <form method="POST" action="{{ route('customer.cart.store', $product) }}">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button class="quick-add-button" type="submit" title="Add {{ $product->name }} to cart" aria-label="Add {{ $product->name }} to cart">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="20" r="1"/><circle cx="19" cy="20" r="1"/><path d="M3 4h2l2.7 10.4A2 2 0 0 0 9.6 16H18a2 2 0 0 0 2-1.6L21 7H6"/><path d="M12 9v6M9 12h6"/></svg>
                                </button>
                            </form>
                            <a class="arrow" href="{{ route('customer.products.show', $product) }}" aria-label="View {{ $product->name }}">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-products">
                <div><strong>No products found</strong><br><span>Try another search or category.</span></div>
            </div>
        @endforelse
    </div>

    @if ($products->hasPages())
        <div class="catalog-pagination">{{ $products->links() }}</div>
    @endif
</section>
@endsection
