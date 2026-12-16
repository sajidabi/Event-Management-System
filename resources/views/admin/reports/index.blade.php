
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

    <h2 style="color:#17233d; font-size:30px; margin:10px 0 18px;">
        {{ $totalUsers }}
    </h2>

    <div style="display:flex; flex-direction:column; gap:10px;">
        <p style="margin:0; padding:9px 12px; background:#f0ebff; border-radius:6px; display:flex; justify-content:space-between;">
            Admins: <strong>{{ $totalAdmins }}</strong>
        </p>

        <p style="margin:0; padding:9px 12px; background:#f0ebff; border-radius:6px; display:flex; justify-content:space-between;">
            Vendors: <strong>{{ $totalVendors }}</strong>
        </p>

        <p style="margin:0; padding:9px 12px; background:#f0ebff; border-radius:6px; display:flex; justify-content:space-between;">
            Customers: <strong>{{ $totalCustomers }}</strong>
        </p>
    </div>
</div>

    <!-- Services Report -->
<div style="background:#fff; border-radius:12px; padding:22px; box-shadow:0 2px 8px rgba(0,0,0,0.07); border-left:4px solid #0d9488;">
    <h3 style="color:#0d9488; margin-top:0;">Services</h3>

    <h2 style="color:#17233d; font-size:30px; margin:10px 0 18px;">
        {{ $totalServices }}
    </h2>

    <div style="display:flex; flex-direction:column; gap:10px;">
        <p style="margin:0; padding:9px 12px; background:#e6f7f5; border-radius:6px; display:flex; justify-content:space-between;">
            Active: <strong>{{ $activeServices }}</strong>
        </p>

        <p style="margin:0; padding:9px 12px; background:#e6f7f5; border-radius:6px; display:flex; justify-content:space-between;">
            Inactive: <strong>{{ $inactiveServices }}</strong>
        </p>

        <p style="margin:0; padding:9px 12px; background:#e6f7f5; border-radius:6px; display:flex; justify-content:space-between;">
            Categories: <strong>{{ $totalCategories }}</strong>
        </p>
    </div>
</div>

    <!-- Bookings Report -->
<div style="background:#fff; border-radius:12px; padding:22px; box-shadow:0 2px 8px rgba(0,0,0,0.07); border-left:4px solid #2563eb;">
    <h3 style="color:#2563eb; margin-top:0;">Bookings</h3>

    <h2 style="color:#17233d; font-size:30px; margin:10px 0 18px;">
        {{ $totalBookings }}
    </h2>

    <div style="display:flex; flex-direction:column; gap:10px;">
        <p style="margin:0; padding:9px 12px; background:#eff6ff; border-radius:6px; display:flex; justify-content:space-between;">
            Pending: <strong>{{ $pendingBookings }}</strong>
        </p>

        <p style="margin:0; padding:9px 12px; background:#eff6ff; border-radius:6px; display:flex; justify-content:space-between;">
            Accepted: <strong>{{ $acceptedBookings }}</strong>
        </p>

        <p style="margin:0; padding:9px 12px; background:#eff6ff; border-radius:6px; display:flex; justify-content:space-between;">
            Rejected: <strong>{{ $rejectedBookings }}</strong>
        </p>

        <p style="margin:0; padding:9px 12px; background:#eff6ff; border-radius:6px; display:flex; justify-content:space-between;">
            Completed: <strong>{{ $completedBookings }}</strong>
        </p>

        <p style="margin:0; padding:9px 12px; background:#eff6ff; border-radius:6px; display:flex; justify-content:space-between;">
            Cancelled: <strong>{{ $cancelledBookings }}</strong>
        </p>
    </div>
</div>

   <!-- Reviews Report -->
<div style="background:#fff; border-radius:12px; padding:22px; box-shadow:0 2px 8px rgba(0,0,0,0.07); border-left:4px solid #e59b27;">
    <h3 style="color:#b7791f; margin-top:0;">Reviews</h3>

    <h2 style="color:#17233d; font-size:30px; margin:10px 0 18px;">
        {{ $totalReviews }}
    </h2>

    <div style="display:flex; flex-direction:column; gap:10px;">
        <p style="margin:0; padding:9px 12px; background:#fff7e6; border-radius:6px; display:flex; justify-content:space-between;">
            Average Rating:
            <strong style="color:#e59b27;">
                {{ $averageRating ? number_format($averageRating, 1) . ' / 5 ★' : '—' }}
            </strong>
        </p>
    </div>
</div>

</div>

@endsection
