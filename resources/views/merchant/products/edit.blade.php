@extends('layouts.app')

@section('title', 'Edit Product')
@section('workspace_label', 'Merchant Catalog')

@push('styles')
<style>
    .page-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .page-bar h1 {
        margin: 0 0 4px;
        font-size: 25px;
    }

    .page-bar p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
    }

    .btn-back {
        padding: 9px 14px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: var(--text);
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 600;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1.3fr 1fr;
        gap: 20px;
        align-items: start;
    }

    .card h2 {
        margin: 0 0 16px;
        font-size: 17px;
    }

    .field {
        margin-bottom: 15px;
    }

    .field label {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
        font-weight: 600;
    }

    .field input,
    .field select,
    .field textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-family: inherit;
        background: #fff;
    }

    .field input:focus,
    .field select:focus,
    .field textarea:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.16);
    }

    .field-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .existing-grid,
    .preview-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-bottom: 16px;
    }

    .img-card {
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 8px;
        background: #fff;
        font-size: 12px;
    }

    .img-card img {
        width: 100%;
        height: 110px;
        object-fit: cover;
        border-radius: 7px;
        display: block;
        margin-bottom: 8px;
    }

    .img-control {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 4px;
        cursor: pointer;
    }

    .img-remove {
        color: #b91c1c;
        font-weight: 600;
    }

    .upload-box {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 18px;
        text-align: center;
        background: #f8fafc;
        margin-bottom: 14px;
    }

    .upload-box input[type="file"] {
        margin-top: 8px;
        font-size: 13px;
    }

    .btn-submit {
        width: 100%;
        padding: 12px 18px;
        border: 0;
        border-radius: 10px;
        background: linear-gradient(135deg, #ff7a18, #f95e07);
        color: #fff;
        font-size: 14.5px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(249, 115, 22, 0.26);
    }

    @media (max-width: 920px) {
        .form-grid,
        .field-row { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="page-bar">
    <div>
        <h1>Edit Product</h1>
        <p>Update listing details, add new gallery images, or manage existing photos.</p>
    </div>
    <a href="{{ route('merchant.products.index') }}" class="btn-back">&larr; Back to Products</a>
</div>

<form action="{{ route('merchant.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div class="form-grid">
        <section class="card">
            <h2>Product Details</h2>

            <div class="field">
                <label for="product-name">Product Name</label>
                <input id="product-name" type="text" name="name" value="{{ old('name', $product->name) }}" required>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="product-category">Category</label>
                    <select id="product-category" name="category_id">
                        <option value="">Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('category_id', $product->category_id) === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="product-sku">SKU (Optional)</label>
                    <input id="product-sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}">
                </div>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="product-price">Selling Price (&#8377;)</label>
                    <input id="product-price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required>
                </div>

                <div class="field">
                    <label for="product-compare-price">Compare-at Price (Optional)</label>
                    <input id="product-compare-price" type="number" step="0.01" min="0" name="compare_price" value="{{ old('compare_price', $product->compare_price) }}">
                </div>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="product-stock">Stock Quantity</label>
                    <input id="product-stock" type="number" min="0" name="stock" value="{{ old('stock', $product->stock) }}" required>
                </div>

                <div class="field">
                    <label for="product-status">Listing Status</label>
                    <select id="product-status" name="status" required>
                        <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="field">
                <label for="product-description">Description</label>
                <textarea id="product-description" name="description" rows="5">{{ old('description', $product->description) }}</textarea>
            </div>
        </section>

        <section class="card">
            <h2>Product Images</h2>

            @if ($product->images->isNotEmpty())
                <p style="margin:0 0 10px;color:var(--muted);font-size:13px;">Existing gallery images:</p>
                <div class="existing-grid">
                    @foreach ($product->images as $image)
                        <div class="img-card">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}">
                            <label class="img-control">
                                <input type="radio"
                                       name="primary_image_id"
                                       value="{{ $image->id }}"
                                       {{ $image->is_primary ? 'checked' : '' }}>
                                <span>Primary Image</span>
                            </label>
                            <label class="img-control img-remove">
                                <input type="checkbox" name="remove_images[]" value="{{ $image->id }}">
                                <span>Remove</span>
                            </label>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="upload-box">
                <strong style="display:block;font-size:14px;">Add More Images</strong>
                <span style="display:block;font-size:12.5px;color:var(--muted);margin-top:2px;">JPG, PNG, WEBP (max 2 MB each)</span>
                <input id="edit-images-input" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple>
            </div>

            <div id="edit-image-previews" class="preview-grid"></div>

            <button type="submit" class="btn-submit">Update Product</button>
        </section>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        const input = document.getElementById('edit-images-input');
        const previewContainer = document.getElementById('edit-image-previews');

        if (!input || !previewContainer) {
            return;
        }

        input.addEventListener('change', function () {
            previewContainer.innerHTML = '';
            const files = Array.from(input.files || []);

            files.forEach(function (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    const card = document.createElement('div');
                    card.className = 'img-card';

                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.alt = file.name;

                    const caption = document.createElement('span');
                    caption.style.color = 'var(--muted)';
                    caption.textContent = 'New: ' + file.name;

                    card.appendChild(img);
                    card.appendChild(caption);
                    previewContainer.appendChild(card);
                };
                reader.readAsDataURL(file);
            });
        });
    })();
</script>
@endpush
