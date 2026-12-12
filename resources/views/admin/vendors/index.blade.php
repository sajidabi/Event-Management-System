
@extends('admin.layout')

@section('content')

<style>
    @media (max-width: 768px) {
        .vendor-table, .vendor-table tbody, .vendor-table tr, .vendor-table td {
            display: block;
            width: 100%;
        }
        .vendor-table tr:first-child {
            display: none;
        }
        .vendor-table tr {
            border: 1px solid #e5e0f5;
            border-radius: 10px;
            margin-bottom: 12px;
            padding: 6px 4px;
        }
        .vendor-table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .vendor-table td::before {
            content: attr(data-label);
            font-weight: bold;
            color: #17233d;
        }
    }
</style>

<h2 style="color:#17233d; margin-bottom:10px;">Manage Vendors</h2>

@if(session('success'))
    <div style="background:#d4edda; color:#155724; padding:10px; border-radius:7px; margin-bottom:15px;">
        {{ session('success') }}
    </div>
@endif

<form method="GET" action="{{ route('admin.vendors.index') }}" style="margin-bottom:20px;">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Search by name, email or business..."
           style="padding:10px; width:300px; max-width:100%; border:1px solid #ccc; border-radius:7px;">
    <button type="submit"
            style="padding:10px 18px; background:#7655d9; color:#fff; border:none; border-radius:7px;">
        Search
    </button>
</form>

<table class="vendor-table" style="width:100%; border-collapse:collapse; background:#fff;">
    <tr style="background:#f0ebff; text-align:left;">
        <th style="padding:10px;">Name</th>
        <th style="padding:10px;">Email</th>
        <th style="padding:10px;">Business Name</th>
        <th style="padding:10px;">Phone</th>
        <th style="padding:10px;">Address</th>
        <th style="padding:10px;">Services</th>
        <th style="padding:10px;">Status</th>
    </tr>

    @forelse($vendors as $vendor)
        <tr style="border-top:1px solid #eee;">
            <td data-label="Name" style="padding:10px;">{{ $vendor->name }}</td>
            <td data-label="Email" style="padding:10px;">{{ $vendor->email }}</td>
            <td data-label="Business Name" style="padding:10px;">{{ $vendor->vendorProfile->business_name ?? '—' }}</td>
            <td data-label="Phone" style="padding:10px;">{{ $vendor->vendorProfile->phone ?? '—' }}</td>
            <td data-label="Address" style="padding:10px;">{{ $vendor->vendorProfile->address ?? '—' }}</td>
            <td data-label="Services" style="padding:10px;">{{ $serviceCounts[$vendor->id] ?? 0 }}</td>

            <td data-label="Status" style="padding:10px;">
                <form method="POST" action="{{ route('admin.vendors.updateStatus', $vendor) }}">
                    @csrf
                    @method('PATCH')

                    <select name="status" onchange="this.form.submit()"
                            style="padding:7px; border:1px solid #ccc; border-radius:6px;">
                        <option value="active" {{ $vendor->status === 'active' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="inactive" {{ $vendor->status === 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" style="padding:10px; color:#777;">No vendors found.</td>
        </tr>
    @endforelse
</table>

<div style="margin-top:15px;">
    {{ $vendors->links() }}
</div>

@endsection
