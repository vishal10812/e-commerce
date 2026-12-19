@extends('layouts.customer')

@section('title', $product->name)

@push('styles')
<style>
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 16px;
        color: var(--muted);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .product-detail {
        display: grid;
        grid-template-columns: 1.05fr 0.95fr;
        gap: 28px;
        align-items: start;
    }

    .gallery-main {
        width: 100%;
        height: 480px;
        display: grid;
        place-items: center;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 16px;
        background: #fff;
    }

    .gallery-main img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .gallery-placeholder {
        color: #94a3b8;
    }

    .gallery-thumbs {
        display: flex;
        gap: 8px;
        margin-top: 10px;
        overflow-x: auto;
    }

    .gallery-thumb {
        width: 68px;
        height: 68px;
        flex: 0 0 68px;
        border: 2px solid #e2e8f0;
        border-radius: 9px;
        object-fit: cover;
        background: #fff;
    }

    .detail-panel {
        padding: 26px;
    }

    .detail-category {
        color: #2563eb;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .detail-panel h1 {
        margin: 8px 0 6px;
        font-size: clamp(27px, 4vw, 38px);
        line-height: 1.12;
        letter-spacing: -0.03em;
    }

    .detail-seller {
        color: var(--muted);
        font-size: 13.5px;
    }

    .detail-price-row {
        display: flex;
        align-items: baseline;
        gap: 10px;
        margin: 22px 0 16px;
        padding: 16px 0;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
    }

    .detail-price {
        font-size: 29px;
        font-weight: 850;
    }

    .detail-compare {
        color: #94a3b8;
        font-size: 14px;
        text-decoration: line-through;
    }

    .detail-description {
        color: var(--text-secondary);
        font-size: 14.5px;
        line-height: 1.75;
    }

    .detail-meta {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin: 18px 0;
    }

    .detail-meta-item {
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 11px 12px;
        background: #f8fafc;
        font-size: 12.5px;
    }

    .detail-meta-item span {
        display: block;
        color: var(--muted);
        margin-bottom: 2px;
    }

    .detail-meta-item strong {
        color: var(--text);
    }

    .cart-form {
        display: grid;
        grid-template-columns: 92px 1fr;
        gap: 10px;
        margin-top: 18px;
    }

    .quantity-field {
        height: 46px;
        border: 1px solid var(--line);
        border-radius: 999px;
        background: #fff;
        padding: 0 10px;
        color: var(--ink);
        font-size: 13px;
    }

    .add-cart-button {
        height: 46px;
        border: 0;
        border-radius: 999px;
        background: linear-gradient(135deg, #ff7a18, #f95e07);
        color: #fff;
        font-size: 13px;
        font-weight: 850;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(249, 115, 22, 0.25);
    }

    .related-section {
        margin-top: 30px;
    }

    .related-section h2 {
        margin: 0 0 14px;
        font-size: 21px;
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
    }

    .related-card {
        overflow: hidden;
        padding: 0;
        border-radius: 13px;
        text-decoration: none;
        color: inherit;
    }

    .related-card img,
    .related-placeholder {
        width: 100%;
        height: 150px;
        object-fit: cover;
        background: #f1f5f9;
    }

    .related-placeholder {
        display: grid;
        place-items: center;
        color: #94a3b8;
    }

    .related-body {
        padding: 12px;
    }

    .related-body strong {
        display: block;
        min-height: 42px;
        font-size: 13.5px;
    }

    .related-body span {
        color: #2563eb;
        font-size: 15px;
        font-weight: 850;
    }

    @media (max-width: 860px) {
        .product-detail { grid-template-columns: 1fr; }
        .gallery-main { height: 390px; }
        .related-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 480px) {
        .gallery-main { height: 300px; }
        .detail-panel { padding: 20px; }
        .detail-meta { grid-template-columns: 1fr; }
        .related-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
@php
    $primaryImage = $product->primaryImage ?? $product->images->first();
@endphp
<a class="back-link" href="{{ route('customer.dashboard') }}#products">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>
    Back to products
</a>

<section class="product-detail">
    <div>
        <div class="gallery-main">
            @if ($product->images->isNotEmpty())
                <img id="main-product-image"
                     src="{{ asset('storage/'.$primaryImage->image_path) }}"
                     alt="{{ $product->name }}">
            @else
                <svg class="gallery-placeholder" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
            @endif
        </div>

        @if ($product->images->count() > 1)
            <div class="gallery-thumbs">
                @foreach ($product->images as $image)
                    <img class="gallery-thumb"
                         src="{{ asset('storage/'.$image->image_path) }}"
                         alt="{{ $product->name }} image"
                         data-full-image="{{ asset('storage/'.$image->image_path) }}">
                @endforeach
            </div>
        @endif
    </div>

    <article class="card detail-panel">
        <span class="detail-category">{{ $product->category?->name ?: 'General' }}</span>
        <h1>{{ $product->name }}</h1>
        <span class="detail-seller">Sold by {{ $product->merchant?->name ?: 'Marketplace Merchant' }}</span>

        <div class="detail-price-row">
            <span class="detail-price">₹{{ number_format((float) $product->price, 2) }}</span>
            @if ($product->compare_price && (float) $product->compare_price > (float) $product->price)
                <span class="detail-compare">₹{{ number_format((float) $product->compare_price, 2) }}</span>
            @endif
        </div>

        <p class="detail-description">
            {{ $product->description ?: 'This product is available from a verified merchant on our marketplace.' }}
        </p>

        <div class="detail-meta">
            <div class="detail-meta-item">
                <span>Availability</span>
                <strong>{{ $product->stock }} in stock</strong>
            </div>
            <div class="detail-meta-item">
                <span>SKU</span>
                <strong>{{ $product->sku ?: 'Not provided' }}</strong>
            </div>
        </div>

        @if ($product->stock > 0)
            <form class="cart-form" method="POST" action="{{ route('customer.cart.store', $product) }}">
                @csrf
                <input class="quantity-field" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" aria-label="Quantity">
                <button class="add-cart-button" type="submit">Add to Cart</button>
            </form>
        @endif
    </article>
</section>

@if ($relatedProducts->isNotEmpty())
    <section class="related-section">
        <h2>You may also like</h2>
        <div class="related-grid">
            @foreach ($relatedProducts as $relatedProduct)
                <a class="card related-card" href="{{ route('customer.products.show', $relatedProduct) }}">
                    @if ($relatedProduct->primaryImage)
                        <img src="{{ asset('storage/'.$relatedProduct->primaryImage->image_path) }}" alt="{{ $relatedProduct->name }}">
                    @else
                        <div class="related-placeholder">
                            <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                        </div>
                    @endif
                    <div class="related-body">
                        <strong>{{ $relatedProduct->name }}</strong>
                        <span>₹{{ number_format((float) $relatedProduct->price, 2) }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endif
@endsection
