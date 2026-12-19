@extends('layouts.customer')

@section('title', 'Shopping Cart')

@push('styles')
<style>
    .cart-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin: 8px 0 20px;
    }

    .cart-heading h1 {
        margin: 0;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 38px;
        letter-spacing: -0.035em;
    }

    .cart-heading span {
        color: var(--muted);
        font-size: 12.5px;
    }

    .cart-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 330px;
        gap: 18px;
        align-items: start;
    }

    .cart-items,
    .cart-summary {
        border: 1px solid var(--line);
        border-radius: 14px;
        background: #fff;
    }

    .cart-item {
        display: grid;
        grid-template-columns: 112px minmax(0, 1fr) auto;
        gap: 16px;
        align-items: center;
        padding: 16px;
        border-bottom: 1px solid #efefe8;
    }

    .cart-item:last-child {
        border-bottom: 0;
    }

    .cart-image,
    .cart-placeholder {
        width: 112px;
        height: 112px;
        border-radius: 10px;
        object-fit: cover;
        background: #fff4eb;
    }

    .cart-placeholder {
        display: grid;
        place-items: center;
        color: #ea580c;
    }

    .cart-product-category {
        color: var(--muted);
        font-size: 10.5px;
        font-weight: 850;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .cart-product-name {
        margin: 5px 0 8px;
        font-size: 16px;
    }

    .cart-product-price {
        color: var(--ink);
        font-size: 15.5px;
        font-weight: 850;
    }

    .cart-controls {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 13px;
    }

    .quantity-form {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .quantity-form input {
        width: 58px;
        height: 36px;
        border: 1px solid var(--line);
        border-radius: 8px;
        padding: 0 7px;
        color: var(--ink);
        background: #fff;
    }

    .quantity-form button,
    .remove-button {
        height: 36px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: #fff;
        color: var(--ink);
        font-size: 11.5px;
        font-weight: 800;
    }

    .quantity-form button {
        padding: 0 10px;
        cursor: pointer;
    }

    .remove-button {
        border: 0;
        background: transparent;
        color: #9c4b46;
        cursor: pointer;
    }

    .line-total {
        min-width: 92px;
        text-align: right;
    }

    .line-total span {
        display: block;
        color: var(--muted);
        font-size: 10.5px;
    }

    .line-total strong {
        display: block;
        margin-top: 4px;
        font-size: 16px;
    }

    .cart-summary {
        position: sticky;
        top: 100px;
        padding: 18px;
    }

    .cart-summary h2 {
        margin: 0 0 15px;
        font-size: 17px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
        color: var(--muted);
        font-size: 12.5px;
    }

    .summary-row strong {
        color: var(--ink);
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px solid var(--line);
        font-size: 14px;
        font-weight: 850;
    }

    .summary-total strong {
        font-size: 21px;
    }

    .checkout-button {
        width: 100%;
        height: 48px;
        margin-top: 18px;
        border: 0;
        border-radius: 999px;
        background: var(--dark);
        color: #fff;
        font-size: 13px;
        font-weight: 850;
        cursor: pointer;
        opacity: 0.65;
    }

    .continue-link {
        display: block;
        margin-top: 12px;
        text-align: center;
        color: #65675f;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
    }

    .empty-cart {
        min-height: 320px;
        display: grid;
        place-items: center;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: #fff;
        text-align: center;
    }

    .empty-cart h1 {
        margin: 14px 0 6px;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 30px;
    }

    .empty-cart p {
        margin: 0 0 18px;
        color: var(--muted);
        font-size: 13px;
    }

    .empty-cart a {
        display: inline-flex;
        height: 43px;
        align-items: center;
        border-radius: 999px;
        background: var(--dark);
        color: #fff;
        padding: 0 16px;
        text-decoration: none;
        font-size: 12.5px;
        font-weight: 850;
    }

    @media (max-width: 820px) {
        .cart-layout { grid-template-columns: 1fr; }
        .cart-summary { position: static; }
    }

    @media (max-width: 560px) {
        .cart-item {
            grid-template-columns: 84px minmax(0, 1fr);
            align-items: start;
        }

        .cart-image,
        .cart-placeholder {
            width: 84px;
            height: 84px;
        }

        .line-total {
            grid-column: 2;
            text-align: left;
        }

        .cart-controls {
            grid-column: 1 / -1;
            justify-content: space-between;
        }
    }
</style>
@endpush

@section('content')
@if ($cart->items->isEmpty())
    <section class="empty-cart">
        <div>
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="1.4"><circle cx="9" cy="20" r="1"/><circle cx="19" cy="20" r="1"/><path d="M3 4h2l2.7 10.4A2 2 0 0 0 9.6 16H18a2 2 0 0 0 2-1.6L21 7H6"/></svg>
            <h1>Your cart is empty</h1>
            <p>Discover the collection and add something you love.</p>
            <a href="{{ route('customer.dashboard') }}#collection">Continue shopping</a>
        </div>
    </section>
@else
    <div class="cart-heading">
        <h1>Shopping Cart</h1>
        <span>{{ $cart->items->sum('quantity') }} {{ \Illuminate\Support\Str::plural('item', $cart->items->sum('quantity')) }}</span>
    </div>

    <div class="cart-layout">
        <div class="cart-items">
            @foreach ($cart->items as $item)
                <article class="cart-item">
                    @if ($item->product->primaryImage)
                        <img class="cart-image"
                             src="{{ asset('storage/'.$item->product->primaryImage->image_path) }}"
                             alt="{{ $item->product->name }}">
                    @else
                        <div class="cart-placeholder">
                            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                        </div>
                    @endif

                    <div>
                        <span class="cart-product-category">{{ $item->product->category?->name ?: 'Collection' }}</span>
                        <h2 class="cart-product-name">{{ $item->product->name }}</h2>
                        <span class="cart-product-price">₹{{ number_format((float) $item->unit_price, 2) }}</span>

                        <div class="cart-controls">
                            <form class="quantity-form" method="POST" action="{{ route('customer.cart.update', $item) }}">
                                @csrf
                                @method('PATCH')
                                <input type="number"
                                       name="quantity"
                                       value="{{ $item->quantity }}"
                                       min="1"
                                       max="{{ $item->product->stock }}"
                                       aria-label="Quantity for {{ $item->product->name }}">
                                <button type="submit">Update</button>
                            </form>

                            <form method="POST" action="{{ route('customer.cart.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button class="remove-button" type="submit">Remove</button>
                            </form>
                        </div>
                    </div>

                    <div class="line-total">
                        <span>Subtotal</span>
                        <strong>₹{{ number_format((float) $item->unit_price * $item->quantity, 2) }}</strong>
                    </div>
                </article>
            @endforeach
        </div>

        <aside class="cart-summary">
            <h2>Order Summary</h2>
            <div class="summary-row">
                <span>Subtotal</span>
                <strong>₹{{ number_format($subtotal, 2) }}</strong>
            </div>
            <div class="summary-row">
                <span>Delivery</span>
                <strong>Calculated at checkout</strong>
            </div>
            <div class="summary-total">
                <span>Estimated total</span>
                <strong>₹{{ number_format($subtotal, 2) }}</strong>
            </div>
            <button class="checkout-button" type="button" disabled>Checkout coming next</button>
            <a class="continue-link" href="{{ route('customer.dashboard') }}#collection">Continue shopping</a>
        </aside>
    </div>
@endif
@endsection
