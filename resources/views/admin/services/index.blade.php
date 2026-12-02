@extends('admin.layout')

@section('content')

<style>
    @media (max-width: 768px) {
        .service-table, .service-table tbody, .service-table tr, .service-table td {
            display: block;
            width: 100%;
        }
        .service-table tr:first-child {
            display: none;
        }
        .service-table tr {
            border: 1px solid #e5e0f5;
            border-radius: 10px;
            margin-bottom: 12px;
            padding: 6px 4px;
        }
        .service-table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .service-table td::before {
            content: attr(data-label);
            font-weight: bold;
            color: #17233d;
        }
    }
</style>

<h2 style="color:#17233d; margin-bottom:10px;">Manage Services</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif
@if(session('error'))
    <p style="color:red;">{{ session('error') }}</p>
@endif

<form method="GET" action="{{ route('admin.services.index') }}" style="margin-bottom:20px;">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Search by service name or category..."
           style="padding:10px; width:300px; max-width:100%; border:1px solid #ccc; border-radius:7px;">
    <button type="submit"
            style="padding:10px 18px; background:#7655d9; color:#fff; border:none; border-radius:7px;">
        Search
    </button>
</form>

<table class="service-table" style="width:100%; border-collapse:collapse; background:#fff;">
    <tr style="background:#f0ebff; text-align:left;">
        <th style="padding:10px;">Service Name</th>
        <th style="padding:10px;">Vendor</th>
        <th style="padding:10px;">Category</th>
        <th style="padding:10px;">Price</th>
        <th style="padding:10px;">Status</th>
        <th style="padding:10px;">Created</th>
        <th style="padding:10px;">Actions</th>
    </tr>
    @forelse($services as $service)
        <tr style="border-top:1px solid #eee;">
            <td data-label="Service Name" style="padding:10px;">{{ $service->service_name }}</td>
            <td data-label="Vendor" style="padding:10px;">{{ $vendorNames[$service->vendor_id] ?? '—' }}</td>
            <td data-label="Category" style="padding:10px;">{{ $service->category ?? '—' }}</td>
            <td data-label="Price" style="padding:10px;">{{ $service->price ? 'Rs. ' . number_format($service->price) : '—' }}</td>
            <td data-label="Status" style="padding:10px;">
                <form method="POST" action="{{ route('admin.services.updateStatus', $service) }}">
                    @csrf
                    @method('PATCH')
                    <select name="status" onchange="this.form.submit()">
                        <option value="active" {{ $service->status === 'active' ? 'selected' : '' }}>active</option>
                        <option value="inactive" {{ $service->status === 'inactive' ? 'selected' : '' }}>inactive</option>
                    </select>
                </form>
            </td>
            <td data-label="Created" style="padding:10px;">{{ $service->created_at->format('d M Y') }}</td>
            <td data-label="Actions" style="padding:10px;">
                <form method="POST" action="{{ route('admin.services.destroy', $service) }}"
                      onsubmit="return confirm('Delete {{ $service->service_name }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="color:red; background:none; border:none; cursor:pointer;">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" style="padding:10px; color:#777;">No services found.</td></tr>
    @endforelse
</table>

<div style="margin-top:15px;">
    {{ $services->links() }}
</div>

@endsection