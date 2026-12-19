@extends('layouts.app')

@section('title', 'Add Product')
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
        grid-template-columns: 1.35fr 0.9fr;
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

    .upload-box {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        background: #f8fafc;
        margin-bottom: 14px;
    }

    .upload-box input[type="file"] {
        margin-top: 10px;
        font-size: 13px;
    }

    .preview-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .preview-item {
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 8px;
        background: #fff;
        font-size: 12px;
    }

    .preview-item img {
        width: 100%;
        height: 110px;
        object-fit: cover;
        border-radius: 7px;
        display: block;
        margin-bottom: 6px;
    }

    .preview-radio {
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
        cursor: pointer;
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
        margin-top: 10px;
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
        <h1>Add New Product</h1>
        <p>Create a product listing with details, pricing, inventory, and multiple images.</p>
    </div>
    <a href="{{ route('merchant.products.index') }}" class="btn-back">&larr; Back to Products</a>
</div>

<form action="{{ route('merchant.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-grid">
        <section class="card">
            <h2>Product Details</h2>

            <div class="field">
                <label for="product-name">Product Name</label>
                <input id="product-name" type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Wireless Noise-Canceling Headphones" required>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="product-category">Category</label>
                    <select id="product-category" name="category_id">
                        <option value="">Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="product-sku">SKU (Optional)</label>
                    <input id="product-sku" type="text" name="sku" value="{{ old('sku') }}" placeholder="e.g. ELEC-1001">
                </div>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="product-price">Selling Price (&#8377;)</label>
                    <input id="product-price" type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" placeholder="999.00" required>
                </div>

                <div class="field">
                    <label for="product-compare-price">Compare-at Price (Optional)</label>
                    <input id="product-compare-price" type="number" step="0.01" min="0" name="compare_price" value="{{ old('compare_price') }}" placeholder="1299.00">
                </div>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="product-stock">Stock Quantity</label>
                    <input id="product-stock" type="number" min="0" name="stock" value="{{ old('stock', 10) }}" required>
                </div>

                <div class="field">
                    <label for="product-status">Listing Status</label>
                    <select id="product-status" name="status" required>
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="field">
                <label for="product-description">Description</label>
                <textarea id="product-description" name="description" rows="5" placeholder="Describe key features, material, dimensions, and warranty...">{{ old('description') }}</textarea>
            </div>
        </section>

        <section class="card">
            <h2>Product Images</h2>
            <p style="margin:0 0 14px;color:var(--muted);font-size:13.5px;">
                Upload up to 6 images (JPG, PNG, WEBP, max 2 MB each). Select which image appears as primary.
            </p>

            <div class="upload-box">
                <strong style="display:block;font-size:14px;">Choose Product Images</strong>
                <span style="display:block;font-size:12.5px;color:var(--muted);margin-top:2px;">You can select multiple files at once</span>
                <input id="product-images-input" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple>
            </div>

            <div id="image-previews" class="preview-grid"></div>

            <button type="submit" class="btn-submit">Save Product</button>
        </section>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        const input = document.getElementById('product-images-input');
        const previewContainer = document.getElementById('image-previews');

        if (!input || !previewContainer) {
            return;
        }

        input.addEventListener('change', function () {
            previewContainer.innerHTML = '';
            const files = Array.from(input.files || []);

            files.forEach(function (file, index) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    const card = document.createElement('div');
                    card.className = 'preview-item';

                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.alt = file.name;

                    const label = document.createElement('label');
                    label.className = 'preview-radio';

                    const radio = document.createElement('input');
                    radio.type = 'radio';
                    radio.name = 'primary_index';
                    radio.value = String(index);
                    if (index === 0) {
                        radio.checked = true;
                    }

                    const text = document.createElement('span');
                    text.textContent = index === 0 ? 'Primary Cover' : 'Set as Primary';

                    label.appendChild(radio);
                    label.appendChild(text);
                    card.appendChild(img);
                    card.appendChild(label);
                    previewContainer.appendChild(card);
                };
                reader.readAsDataURL(file);
            });
        });
    })();
</script>
@endpush
