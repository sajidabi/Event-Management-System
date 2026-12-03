@extends('admin.layout')

@section('content')

<h2 style="color:#17233d; margin-bottom:15px;">Reports</h2>

<div style="display:flex; flex-wrap:wrap; gap:15px;">

    <div style="background:#fff; border-radius:10px; padding:20px; min-width:220px; flex:1; box-shadow:0 1px 4px rgba(0,0,0,0.08);">
        <h3 style="color:#7655d9; margin-top:0;">Users</h3>
        <p>Total Users: <strong>{{ $totalUsers }}</strong></p>
        <p>Admins: <strong>{{ $totalAdmins }}</strong></p>
        <p>Vendors: <strong>{{ $totalVendors }}</strong></p>
        <p>Customers: <strong>{{ $totalCustomers }}</strong></p>
    </div>

    <div style="background:#fff; border-radius:10px; padding:20px; min-width:220px; flex:1; box-shadow:0 1px 4px rgba(0,0,0,0.08);">
        <h3 style="color:#7655d9; margin-top:0;">Services</h3>
        <p>Total Services: <strong>{{ $totalServices }}</strong></p>
        <p>Active: <strong>{{ $activeServices }}</strong></p>
        <p>Inactive: <strong>{{ $inactiveServices }}</strong></p>
        <p>Categories: <strong>{{ $totalCategories }}</strong></p>
    </div>

    <div style="background:#fff; border-radius:10px; padding:20px; min-width:220px; flex:1; box-shadow:0 1px 4px rgba(0,0,0,0.08);">
        <h3 style="color:#7655d9; margin-top:0;">Bookings</h3>
        <p>Total Bookings: <strong>{{ $totalBookings }}</strong></p>
        <p>Pending: <strong>{{ $pendingBookings }}</strong></p>
        <p>Accepted: <strong>{{ $acceptedBookings }}</strong></p>
        <p>Rejected: <strong>{{ $rejectedBookings }}</strong></p>
        <p>Completed: <strong>{{ $completedBookings }}</strong></p>
        <p>Cancelled: <strong>{{ $cancelledBookings }}</strong></p>
    </div>

    <div style="background:#fff; border-radius:10px; padding:20px; min-width:220px; flex:1; box-shadow:0 1px 4px rgba(0,0,0,0.08);">
        <h3 style="color:#7655d9; margin-top:0;">Reviews</h3>
        <p>Total Reviews: <strong>{{ $totalReviews }}</strong></p>
        <p>Average Rating: <strong>{{ $averageRating ? number_format($averageRating, 1) . ' / 5' : '—' }}</strong></p>
    </div>

</div>

@endsection