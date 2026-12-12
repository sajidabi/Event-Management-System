
@extends('admin.layout')

@section('content')

<div style="margin-bottom:25px;">
    <h2 style="color:#17233d; margin:0 0 8px;">Reports & Analytics</h2>
    <p style="color:#777; margin:0;">Overview of your EventEase platform performance.</p>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:18px;">

    <!-- Users Report -->
    <div style="background:#fff; border-radius:12px; padding:22px; box-shadow:0 2px 8px rgba(0,0,0,0.07); border-left:4px solid #7655d9;">
        <h3 style="color:#7655d9; margin-top:0;">Users</h3>
        <h2 style="color:#17233d; font-size:30px; margin:10px 0;">{{ $totalUsers }}</h2>
        <p>Admins: <strong>{{ $totalAdmins }}</strong></p>
        <p>Vendors: <strong>{{ $totalVendors }}</strong></p>
        <p>Customers: <strong>{{ $totalCustomers }}</strong></p>
    </div>

    <!-- Services Report -->
    <div style="background:#fff; border-radius:12px; padding:22px; box-shadow:0 2px 8px rgba(0,0,0,0.07); border-left:4px solid #0d9488;">
        <h3 style="color:#0d9488; margin-top:0;">Services</h3>
        <h2 style="color:#17233d; font-size:30px; margin:10px 0;">{{ $totalServices }}</h2>
        <p>Active: <strong>{{ $activeServices }}</strong></p>
        <p>Inactive: <strong>{{ $inactiveServices }}</strong></p>
        <p>Categories: <strong>{{ $totalCategories }}</strong></p>
    </div>

    <!-- Bookings Report -->
    <div style="background:#fff; border-radius:12px; padding:22px; box-shadow:0 2px 8px rgba(0,0,0,0.07); border-left:4px solid #2563eb;">
        <h3 style="color:#2563eb; margin-top:0;">Bookings</h3>
        <h2 style="color:#17233d; font-size:30px; margin:10px 0;">{{ $totalBookings }}</h2>
        <p>Pending: <strong>{{ $pendingBookings }}</strong></p>
        <p>Accepted: <strong>{{ $acceptedBookings }}</strong></p>
        <p>Rejected: <strong>{{ $rejectedBookings }}</strong></p>
        <p>Completed: <strong>{{ $completedBookings }}</strong></p>
        <p>Cancelled: <strong>{{ $cancelledBookings }}</strong></p>
    </div>

    <!-- Reviews Report -->
    <div style="background:#fff; border-radius:12px; padding:22px; box-shadow:0 2px 8px rgba(0,0,0,0.07); border-left:4px solid #e59b27;">
        <h3 style="color:#b7791f; margin-top:0;">Reviews</h3>
        <h2 style="color:#17233d; font-size:30px; margin:10px 0;">{{ $totalReviews }}</h2>
        <p>Average Rating:</p>
        <h3 style="color:#e59b27; margin:5px 0;">
            {{ $averageRating ? number_format($averageRating, 1) . ' / 5' : '—' }} ★
        </h3>
    </div>

</div>

@endsection
