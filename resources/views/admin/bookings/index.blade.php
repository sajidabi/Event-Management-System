@extends('admin.layout')

@section('content')

<style>
    @media (max-width: 768px) {
        .booking-table, .booking-table tbody, .booking-table tr, .booking-table td {
            display: block;
            width: 100%;
        }
        .booking-table tr:first-child {
            display: none;
        }
        .booking-table tr {
            border: 1px solid #e5e0f5;
            border-radius: 10px;
            margin-bottom: 12px;
            padding: 6px 4px;
        }
        .booking-table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .booking-table td::before {
            content: attr(data-label);
            font-weight: bold;
            color: #17233d;
        }
    }
</style>

<h2 style="color:#17233d; margin-bottom:10px;">Manage Bookings</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif
@if(session('error'))
    <p style="color:red;">{{ session('error') }}</p>
@endif

<form method="GET" action="{{ route('admin.bookings.index') }}" style="margin-bottom:20px;">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Search by event name or type..."
           style="padding:10px; width:260px; max-width:100%; border:1px solid #ccc; border-radius:7px;">
    <select name="status" style="padding:10px; border:1px solid #ccc; border-radius:7px;">
        <option value="">All Status</option>
        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>pending</option>
        <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>accepted</option>
        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>rejected</option>
        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>completed</option>
        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>cancelled</option>
    </select>
    <button type="submit"
            style="padding:10px 18px; background:#7655d9; color:#fff; border:none; border-radius:7px;">
        Search
    </button>
</form>

<table class="booking-table" style="width:100%; border-collapse:collapse; background:#fff;">
    <tr style="background:#f0ebff; text-align:left;">
        <th style="padding:10px;">Event Name</th>
        <th style="padding:10px;">Customer</th>
        <th style="padding:10px;">Vendor</th>
        <th style="padding:10px;">Service</th>
        <th style="padding:10px;">Event Date</th>
        <th style="padding:10px;">Guests</th>
        <th style="padding:10px;">Status</th>
        <th style="padding:10px;">Actions</th>
    </tr>
    @forelse($bookings as $booking)
        <tr style="border-top:1px solid #eee;">
            <td data-label="Event Name" style="padding:10px;">{{ $booking->event_name }}</td>
            <td data-label="Customer" style="padding:10px;">{{ $userNames[$booking->customer_id] ?? '—' }}</td>
            <td data-label="Vendor" style="padding:10px;">{{ $userNames[$booking->vendor_id] ?? '—' }}</td>
            <td data-label="Service" style="padding:10px;">{{ $serviceNames[$booking->service_id] ?? '—' }}</td>
            <td data-label="Event Date" style="padding:10px;">{{ $booking->event_date }}</td>
            <td data-label="Guests" style="padding:10px;">{{ $booking->guest_count ?? '—' }}</td>
            <td data-label="Status" style="padding:10px;">{{ $booking->status }}</td>
            <td data-label="Actions" style="padding:10px;">
                <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}"
                      onsubmit="return confirm('Delete this booking?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="color:red; background:none; border:none; cursor:pointer;">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" style="padding:10px; color:#777;">No bookings found.</td></tr>
    @endforelse
</table>

<div style="margin-top:15px;">
    {{ $bookings->links() }}
</div>

@endsection