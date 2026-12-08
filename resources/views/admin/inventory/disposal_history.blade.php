@extends('admin.layouts.app')

@section('title', 'Disposal History')

@section('breadcrumb', 'Disposal History')

@section('content')
<div class="dash-header">
    <div class="dash-header-content">
        <h1>Disposal History</h1>
        <p class="page-description">Record of expired or disposed inventory items.</p>
    </div>
    <div class="dash-header-actions">
        <a href="{{ route('admin.inventory.index') }}" class="btn-secondary">Back to Inventory</a>
    </div>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="section-card">
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Quantity Disposed</th>
                    <th>Disposal Type</th>
                    <th>Description</th>
                    <th>Disposed By</th>
                </tr>
            </thead>
            <tbody>
                @forelse($disposals as $disposal)
                    <tr>
                        <td>{{ $disposal->disposed_at->format('M d, Y - g:i A') }}</td>
                        <td>
                            @if($disposal->inventory && $disposal->inventory->item)
                                {{ $disposal->inventory->item->name }}
                            @else
                                <em>Item deleted</em>
                            @endif
                        </td>
                        <td>
                            @if($disposal->inventory && $disposal->inventory->item && $disposal->inventory->item->subcategory)
                                {{ $disposal->inventory->item->subcategory->category->name ?? 'Unknown' }} > {{ $disposal->inventory->item->subcategory->name }}
                            @else
                                <em>Unknown</em>
                            @endif
                        </td>
                        <td style="font-weight:600;">{{ $disposal->quantity_disposed }}</td>
                        <td>
                            @if($disposal->disposal_type === 'throw')
                                <span class="badge-warning">Thrown Away</span>
                            @elseif($disposal->disposal_type === 'others')
                                <span class="badge-info">Other</span>
                            @else
                                <em>Unknown</em>
                            @endif
                        </td>
                        <td>
                            @if($disposal->disposal_type === 'others' && $disposal->other_description)
                                {{ $disposal->other_description }}
                            @else
                                <em>-</em>
                            @endif
                        </td>
                        <td>
                            @if($disposal->disposedBy)
                                {{ $disposal->disposedBy->first_name }} {{ $disposal->disposedBy->last_name }}
                            @else
                                <em>Unknown</em>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;padding:2rem;">
                            <p style="color:#888;">No disposal records found.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($disposals->hasPages())
        <div class="pagination">
            {{ $disposals->links() }}
        </div>
    @endif
</div>

<style>
.badge-warning {
    background: #ffc107;
    color: #333;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 500;
}

.badge-info {
    background: #3b82f6;
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 500;
}

.pagination {
    margin-top: 1.5rem;
    display: flex;
    justify-content: center;
}

.table-scroll {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    width: 100%;
}

.data-table {
    width: 100%;
    min-width: 900px;
    border-collapse: collapse;
}

.data-table th {
    background: #f9fafb;
    padding: 0.75rem 1rem;
    text-align: left;
    font-weight: 600;
    color: #374151;
    border-bottom: 2px solid #e5e7eb;
}

.data-table td {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #e5e7eb;
}

.data-table tr:hover {
    background: #f9fafb;
}
</style>
@endsection
