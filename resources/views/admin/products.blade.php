@extends('layouts.admin')
@section('title', 'Products')
@section('content')

<style>
    .products-layout {
        display: grid;
        grid-template-columns: 1fr 360px;
        gap: 1.5rem;
        align-items: start;
    }
    .product-list-card {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 16px;
        overflow: hidden;
        min-width: 0;
    }
    .add-product-card {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 16px;
        padding: 1.25rem;
        position: sticky;
        top: 80px;
    }
    .add-product-card h2 {
        font-size: 0.85rem;
        font-weight: 600;
        color: #FAF7F2;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .table-wrapper {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin: 0 -1px;
    }
    .admin-table {
        width: 100%;
        min-width: 600px;
        border-collapse: collapse;
        font-size: 0.8rem;
    }
    .admin-table th {
        font-size: 0.6rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: rgba(250,247,242,0.3);
        padding: 10px 12px;
        text-align: left;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        font-weight: 600;
        white-space: nowrap;
    }
    .admin-table td {
        padding: 10px 12px;
        border-bottom: 1px solid rgba(255,255,255,0.03);
        vertical-align: middle;
    }
    .admin-table tbody tr:hover td {
        background: rgba(255,255,255,0.02);
    }
    .product-cell {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .product-thumb {
        width: 40px;
        height: 40px;
        min-width: 40px;
        border-radius: 8px;
        background: rgba(107,26,42,0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }
    .product-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .product-info {
        min-width: 0;
        flex: 1;
    }
    .product-info .name {
        font-weight: 600;
        font-size: 0.8rem;
        color: #FAF7F2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .product-info .desc {
        font-size: 0.65rem;
        color: rgba(250,247,242,0.3);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .category-tag {
        font-size: 0.6rem;
        background: rgba(107,26,42,0.15);
        color: #c4a0a8;
        padding: 2px 10px;
        border-radius: 999px;
        white-space: nowrap;
        display: inline-block;
    }
    .price-text {
        color: #fbbf24;
        font-weight: 600;
        white-space: nowrap;
    }
    .stock-badge {
        font-weight: 600;
        white-space: nowrap;
    }
    .stock-badge.in-stock { color: #4ade80; }
    .stock-badge.low-stock { color: #fbbf24; }
    .stock-badge.out-of-stock { color: #f87171; }
    .action-cell {
        display: flex;
        gap: 4px;
        justify-content: flex-end;
        flex-wrap: wrap;
    }
    .btn-edit {
        background: rgba(96,165,250,0.12);
        color: #60a5fa;
        border: 1px solid rgba(96,165,250,0.15);
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 0.65rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 3px;
        white-space: nowrap;
    }
    .btn-edit:hover {
        background: rgba(96,165,250,0.25);
    }
    .btn-danger {
        background: rgba(239,68,68,0.1);
        color: #f87171;
        border: 1px solid rgba(239,68,68,0.15);
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 0.65rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 3px;
        white-space: nowrap;
    }
    .btn-danger:hover {
        background: rgba(239,68,68,0.25);
    }
    .btn-primary {
        background: linear-gradient(135deg, #6B1A2A, #4e1220);
        color: #FAF7F2;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        width: 100%;
        justify-content: center;
    }
    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(107,26,42,0.3);
    }
    .form-group {
        margin-bottom: 0.75rem;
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
        font-size: 0.8rem;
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
        gap: 8px;
    }
    select.form-input option { background: #1a0f12; }
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 0.75rem;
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
    .list-header {
        padding: 0.8rem 1.2rem;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .list-header h2 {
        font-size: 0.85rem;
        font-weight: 600;
        color: #FAF7F2;
    }
    .list-header h2 span {
        font-weight: 400;
        color: rgba(250,247,242,0.2);
        font-size: 0.75rem;
    }
    .pagination-wrap {
        padding: 0.75rem 1.2rem;
        border-top: 1px solid rgba(255,255,255,0.06);
    }
    .pagination-wrap nav {
        display: flex;
        justify-content: center;
    }
    .pagination-wrap .pagination {
        display: flex;
        gap: 4px;
        list-style: none;
        padding: 0;
        margin: 0;
        flex-wrap: wrap;
        justify-content: center;
    }
    .pagination-wrap .page-item {
        display: inline;
    }
    .pagination-wrap .page-link {
        display: block;
        padding: 4px 10px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 6px;
        color: rgba(250,247,242,0.5);
        font-size: 0.7rem;
        text-decoration: none;
        transition: all 0.2s;
    }
    .pagination-wrap .page-link:hover {
        background: rgba(107,26,42,0.3);
        color: #FAF7F2;
    }
    .pagination-wrap .active .page-link {
        background: #6B1A2A;
        color: #FAF7F2;
        border-color: #6B1A2A;
    }
    .pagination-wrap .disabled .page-link {
        opacity: 0.3;
        pointer-events: none;
    }

    @media (max-width: 1024px) {
        .products-layout {
            grid-template-columns: 1fr;
        }
        .add-product-card {
            position: relative;
            top: 0;
        }
    }
    @media (max-width: 768px) {
        .admin-table { font-size: 0.7rem; min-width: 500px; }
        .admin-table th, .admin-table td { padding: 6px 8px; }
        .product-info .name { font-size: 0.7rem; }
        .product-info .desc { font-size: 0.55rem; }
        .product-thumb { width: 32px; height: 32px; min-width: 32px; }
        .hide-mobile { display: none; }
        .btn-edit, .btn-danger { font-size: 0.55rem; padding: 3px 6px; }
        .add-product-card { padding: 1rem; }
        .form-row { grid-template-columns: 1fr; }
        .list-header { padding: 0.6rem 1rem; }
        .list-header h2 { font-size: 0.75rem; }
    }
    @media (max-width: 480px) {
        .admin-table { font-size: 0.6rem; min-width: 380px; }
        .admin-table th, .admin-table td { padding: 4px 6px; }
        .product-thumb { width: 28px; height: 28px; min-width: 28px; }
        .product-info .name { font-size: 0.6rem; }
        .category-tag { font-size: 0.5rem; padding: 1px 6px; }
        .price-text { font-size: 0.6rem; }
        .action-cell { gap: 2px; }
        .btn-edit, .btn-danger { font-size: 0.5rem; padding: 2px 5px; }
        .btn-edit i, .btn-danger i { width: 10px; height: 10px; }
        .add-product-card { padding: 0.75rem; }
        .form-input { font-size: 0.7rem; padding: 6px 10px; }
        .list-header { padding: 0.5rem 0.75rem; }
        .list-header h2 { font-size: 0.65rem; }
        .pagination-wrap .page-link { padding: 2px 6px; font-size: 0.6rem; }
    }
</style>

<div class="products-layout">

    {{-- Product list --}}
    <div class="product-list-card">
        <div class="list-header">
            <h2>All Products <span>({{ $products->total() }})</span></h2>
        </div>
        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th class="hide-mobile">Category</th>
                        <th>Price</th>
                        <th class="hide-mobile">Stock</th>
                        <th class="hide-mobile">Featured</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="product-cell">
                                <div class="product-thumb">
                                    @if($product->image)
                                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                                    @else
                                        <svg width="16" height="16" fill="none" stroke="#6B1A2A" stroke-width="1.5" viewBox="0 0 24 24">
                                            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                                            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="product-info">
                                    <div class="name">{{ $product->name }}</div>
                                    <div class="desc">{{ Str::limit($product->description, 30) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="hide-mobile">
                            <span class="category-tag">{{ $product->category->name ?? 'Uncategorized' }}</span>
                        </td>
                        <td class="price-text">₦{{ number_format($product->price, 0) }}</td>
                        <td class="hide-mobile">
                            <span class="stock-badge {{ $product->stock > 10 ? 'in-stock' : ($product->stock > 0 ? 'low-stock' : 'out-of-stock') }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td class="hide-mobile">
                            @if($product->featured)
                                <svg width="14" height="14" fill="#fbbf24" stroke="#fbbf24" stroke-width="1.5" viewBox="0 0 24 24">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                </svg>
                            @else
                                <svg width="14" height="14" fill="none" stroke="rgba(250,247,242,0.15)" stroke-width="1.5" viewBox="0 0 24 24">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                </svg>
                            @endif
                        </td>
                        <td style="text-align:right;">
                            <div class="action-cell">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn-edit">
                                    <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.products.delete', $product) }}" onsubmit="return confirm('Delete {{ addslashes($product->name) }}?')" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger">
                                        <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:rgba(250,247,242,0.25);padding:2rem;">
                            <p style="font-size:0.8rem;">No products yet. Add your first product!</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">
            {{ $products->links() }}
        </div>
    </div>

    {{-- Add product form --}}
    <div class="add-product-card">
        <h2>
            <svg width="18" height="18" fill="none" stroke="#6B1A2A" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="16"/>
                <line x1="8" y1="12" x2="16" y2="12"/>
            </svg>
            Add New Product
        </h2>
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-input" placeholder="e.g. Silk Wrap Dress" required>
            </div>
            <div class="form-group">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-input" required>
                    <option value="">Select category</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-input" rows="2" placeholder="Brief description..."></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Price (₦)</label>
                    <input type="number" name="price" class="form-input" placeholder="45000" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" class="form-input" placeholder="10" min="0" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Product Image</label>
                <input type="file" name="image" accept="image/*" class="form-input" style="padding:6px;">
            </div>
            <div class="checkbox-group">
                <input type="checkbox" name="featured" id="featured" value="1">
                <label for="featured">Mark as Featured Product</label>
            </div>
            <button type="submit" class="btn-primary">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="16"/>
                    <line x1="8" y1="12" x2="16" y2="12"/>
                </svg>
                Add Product
            </button>
        </form>
    </div>
</div>

@endsection