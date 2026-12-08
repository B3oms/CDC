@extends('staff.layouts.app')
@section('title', $category->name)
@section('breadcrumb', $category->name)

@section('content')
@php
    $addItemSubId = $subcategoryId ?: ($subcategories->count() === 1 ? $subcategories->first()->id : null);
@endphp

<div class="dash-header">
    <div class="dash-header-left">
        <div class="category-color-header" style="background-color: {{ $category->color ?? '#10B981' }};">
            <span class="category-color-text">
                {{ strtoupper(substr($category->name, 0, 2)) }}
            </span>
        </div>
        <div>
            <div class="breadcrumb-nav">
                <a href="{{ route('staff.inventory.index') }}">Inventory</a> /
                <span>{{ $category->name }}</span>
            </div>
            <h1>{{ $category->name }}</h1>
            <p class="page-description">Browse items in this category, filter by subcategory, and update stock.</p>
        </div>
    </div>
    <div class="dash-header-actions">
        <x-back-button href="{{ route('staff.inventory.index') }}" label="Back" />
        <a href="{{ route('staff.inventory.subcategory.create', $category->id) }}" class="btn-primary">+ Add Subcategory</a>
        @if($addItemSubId)
            <a href="{{ route('staff.inventory.item.create', $addItemSubId) }}" class="btn-primary">+ Add Item</a>
        @endif
        <a href="{{ route('staff.inventory.category.edit', $category->id) }}" class="btn-secondary">Edit Category</a>
    </div>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert-error">{{ session('error') }}</div>
@endif

@if($subcategories->isEmpty())
<div class="section-card" style="text-align:center;padding:3rem;">
    <p style="color:#888;">No subcategories yet under {{ $category->name }}.</p>
    <a href="{{ route('staff.inventory.subcategory.create', $category->id) }}"
        class="btn-primary" style="margin-top:1rem;display:inline-block;">
        Add First Subcategory
    </a>
</div>
@else
<div class="sub-filter-row">
    <span class="sub-filter-label">Filter</span>
    <a href="{{ route('staff.inventory.category.show', $category->id) }}"
        class="sub-filter-btn {{ empty($subcategoryId) ? 'active' : '' }}">All</a>
    @foreach($subcategories as $sub)
        <a href="{{ route('staff.inventory.category.show', ['id' => $category->id, 'subcategory' => $sub->id]) }}"
            class="sub-filter-btn {{ (string) $subcategoryId === (string) $sub->id ? 'active' : '' }}">
            {{ $sub->name }}
        </a>
    @endforeach
</div>

@if($items->isEmpty())
<div class="section-card" style="text-align:center;padding:3rem;">
    <p style="color:#888;">No items found{{ $subcategoryId ? ' in this subcategory' : '' }}.</p>
    @if($addItemSubId)
        <a href="{{ route('staff.inventory.item.create', $addItemSubId) }}"
            class="btn-primary" style="margin-top:1rem;display:inline-block;">
            Add First Item
        </a>
    @endif
</div>
@else
<div class="item-list-wrap">
    <table class="item-list">
        <thead>
            <tr>
                <th>Item</th>
                <th>Subcategory</th>
                <th>Quantity</th>
                <th>Expires</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td>
                    <div class="item-list-name">{{ $item->name }}</div>
                    @if($item->description)
                        <div class="item-list-desc">{{ $item->description }}</div>
                    @endif
                </td>
                <td>{{ $item->subcategory->name ?? '—' }}</td>
                <td class="{{ ($item->inventory?->quantity ?? 0) <= 10 ? 'text-danger' : '' }}">
                    {{ $item->inventory?->quantity ?? 0 }} {{ $item->unit }}
                </td>
                <td>
                    @if($item->inventory?->expiration_date)
                        {{ \Carbon\Carbon::parse($item->inventory->expiration_date)->format('M d, Y') }}
                    @else
                        No expiry
                    @endif
                </td>
                <td class="item-list-actions">
                    <a href="{{ route('staff.inventory.item.edit', $item->id) }}" class="btn-sm-secondary">Edit</a>
                    <form method="POST" action="{{ route('staff.inventory.item.destroy', $item->id) }}"
                        onsubmit="return confirm('Delete {{ $item->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-sm-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endif
@endsection

@push('styles')
<style>
.dash-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.dash-header-left { display: flex; align-items: center; gap: 14px; min-width: 0; }
.dash-header-left h1 { font-size: clamp(1.125rem, 3vw, 1.75rem); font-weight: 700; color: #1a3d1f; margin: 0; }
.dash-header-actions { display: flex; align-items: center; gap: 0.625rem; flex-wrap: wrap; }
.category-color-header {
    width: 48px; height: 48px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.category-color-text { color: white; font-weight: 700; font-size: 1.1rem; text-shadow: 0 1px 2px rgba(0,0,0,.3); }
.breadcrumb-nav { font-size: 0.78rem; color: #9ca3af; margin-bottom: 0.2rem; }
.breadcrumb-nav a { color: #6b7280; text-decoration: none; }
.sub-filter-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1.25rem;
}
.sub-filter-label {
    font-size: 0.8rem;
    font-weight: 700;
    color: #1a3d1f;
    margin-right: 0.25rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
.sub-filter-btn {
    display: inline-flex;
    align-items: center;
    padding: 0.4rem 0.9rem;
    border: 1px solid #c8e6c9;
    border-radius: 999px;
    background: #fff;
    color: #1a3d1f;
    text-decoration: none;
    font-size: 0.82rem;
    font-weight: 600;
}
.sub-filter-btn:hover {
    background: #eaf3de;
    border-color: #1a3d1f;
}
.sub-filter-btn.active {
    background: #1a3d1f;
    border-color: #1a3d1f;
    color: #fff;
}
.item-list-wrap {
    overflow-x: auto;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
}
.item-list {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
}
.item-list th {
    text-align: left;
    padding: 0.75rem 1rem;
    background: #f8fafc;
    color: #374151;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    border-bottom: 1px solid #e5e7eb;
}
.item-list td {
    padding: 0.85rem 1rem;
    border-bottom: 1px solid #f1f5f9;
    color: #1f2937;
    vertical-align: middle;
}
.item-list tbody tr:last-child td { border-bottom: none; }
.item-list-name { font-weight: 600; color: #111827; }
.item-list-desc { font-size: 0.78rem; color: #6b7280; margin-top: 0.15rem; }
.item-list-actions {
    display: flex;
    gap: 0.4rem;
    justify-content: flex-end;
    white-space: nowrap;
}
.item-list-actions form { display: inline; }
.text-danger { color: #dc3545; font-weight: 600; }
@media (max-width: 768px) {
    .dash-header { flex-direction: column; align-items: flex-start; }
    .dash-header-actions { width: 100%; }
}
</style>
@endpush
