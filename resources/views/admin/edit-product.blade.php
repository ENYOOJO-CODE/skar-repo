@extends('layouts.admin')
@section('title', 'Edit Product')
@section('content')

<style>
    .edit-container {
        max-width: 640px;
        margin: 0 auto;
    }
    .edit-card {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 16px;
        padding: 1.5rem;
    }
    .edit-card h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.8rem;
        font-weight: 400;
        color: #FAF7F2;
        margin-bottom: 0.25rem;
    }
    .edit-card .subtitle {
        color: rgba(250,247,242,0.35);
        font-size: 0.85rem;
        margin-bottom: 1.5rem;
    }
    .form-group {
        margin-bottom: 1rem;
    }
    .form-label {
        display: block;
        font-size: 0.6rem;
        color: rgba(250,247,242,0.4);
        margin-bottom: 3px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        font-weight: 600;
    }
    .form-input {
        width: 100%;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 8px;
        padding: 8px 12px;
        color: #FAF7F2;
        font-size: 0.85rem;
        outline: none;
        transition: all 0.3s;
    }
    .form-input:focus {
        border-color: #6B1A2A;
        background: rgba(255,255,255,0.08);
        box-shadow: 0 0 0 3px rgba(107,26,42,0.15);
    }
    .form-input::placeholder { color: rgba(250,247,242,0.15); }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
    }
    .current-image {
        margin-top: 0.5rem;
        padding: 0.75rem;
        background: rgba(255,255,255,0.03);
        border-radius: 8px;
        border: 1px dashed rgba(255,255,255,0.08);
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .current-image img {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        object-fit: cover;
        background: rgba(255,255,255,0.05);
        flex-shrink: 0;
    }
    .current-image .info p {
        font-size: 0.75rem;
        color: rgba(250,247,242,0.5);
    }
    .current-image .info .label {
        font-size: 0.6rem;
        color: rgba(250,247,242,0.25);
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }
    .btn-group {
        display: flex;
        gap: 0.75rem;
        margin-top: 0.5rem;
    }
    .btn-primary {
        background: linear-gradient(135deg, #6B1A2A, #4e1220);
        color: #FAF7F2;
        border: none;
        border-radius: 10px;
        padding: 10px 24px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(107,26,42,0.3);
    }
    .btn-secondary {
        background: rgba(255,255,255,0.05);
        color: rgba(250,247,242,0.6);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 10px;
        padding: 10px 24px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-secondary:hover {
        background: rgba(255,255,255,0.08);
        color: #FAF7F2;
    }
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 1rem;
    }
    .checkbox-group input[type="checkbox"] {
        accent-color: #6B1A2A;
        width: 16px;
        height: 16px;
        cursor: pointer;
    }
    .checkbox-group label {
        font-size: 0.75rem;
        color: rgba(250,247,242,0.5);
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .edit-card { padding: 1rem; }
        .edit-card h1 { font-size: 1.4rem; }
        .form-row { grid-template-columns: 1fr; }
        .btn-group { flex-direction: column; }
        .btn-group .btn-primary,
        .btn-group .btn-secondary {
            width: 100%;
            justify-content: center;
        }
    }
    @media (max-width: 480px) {
        .edit-card { padding: 0.75rem; }
        .edit-card h1 { font-size: 1.2rem; }
        .edit-card .subtitle { font-size: 0.7rem; }
        .form-input { font-size: 0.75rem; padding: 6px 10px; }
        .current-image { flex-direction: column; text-align: center; }
        .current-image img { width: 80px; height: 80px; }
    }
</style>

<div class="edit-container">
    <div class="edit-card">
        <h1>Edit Product</h1>
        <p class="subtitle">Update product details and image</p>

        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-input" value="{{ old('name', $product->name) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-input" required>
                    <option value="">Select category</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-input" rows="3">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Price (₦)</label>
                    <input type="number" name="price" class="form-input" value="{{ old('price', $product->price) }}" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" class="form-input" value="{{ old('stock', $product->stock) }}" min="0" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Product Image</label>
                <input type="file" name="image" accept="image/*" class="form-input" style="padding:6px;">
                @if($product->image)
                <div class="current-image">
                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                    <div class="info">
                        <p class="label">Current Image</p>
                        <p style="font-size:0.7rem;color:rgba(250,247,242,0.3);">Upload a new image to replace it</p>
                    </div>
                </div>
                @endif
            </div>

            <div class="checkbox-group">
                <input type="checkbox" name="featured" id="featured" value="1" {{ $product->featured ? 'checked' : '' }}>
                <label for="featured">Mark as Featured Product</label>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    Update Product
                </button>
                <a href="{{ route('admin.products') }}" class="btn-secondary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection