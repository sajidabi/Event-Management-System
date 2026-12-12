
@extends('admin.layout')

@section('content')

<h2 style="color:#17233d; margin-bottom:10px;">
    Dashboard Overview
</h2>

<p style="color:#777; margin-bottom:25px;">
    Welcome to EventEase Admin Panel. Manage your platform from here.
</p>

<div style="
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:20px;
">

    <div style="background:#f0ebff; padding:25px; border-radius:10px;">
        <h3 style="color:#7655d9;">{{ $totalUsers }}</h3>
        <p>Total Users</p>
    </div>

    <div style="background:#e8f5ff; padding:25px; border-radius:10px;">
        <h3 style="color:#1684c7;">{{ $totalVendors }}</h3>
        <p>Total Vendors</p>
    </div>

    <div style="background:#e8f8ee; padding:25px; border-radius:10px;">
        <h3 style="color:#269653;">{{ $activeVendors }}</h3>
        <p>Active Vendors</p>
    </div>

    <div style="background:#fff0e8; padding:25px; border-radius:10px;">
        <h3 style="color:#e07835;">{{ $inactiveVendors }}</h3>
        <p>Inactive Vendors</p>
    </div>

    <div style="background:#e8f5ff; padding:25px; border-radius:10px;">
        <h3 style="color:#1684c7;">{{ $totalServices }}</h3>
        <p>Total Services</p>
    </div>

    <div style="background:#f0ebff; padding:25px; border-radius:10px;">
        <h3 style="color:#7655d9;">{{ $totalBookings }}</h3>
        <p>Total Bookings</p>
    </div>

</div>

<!-- Booking Status Summary -->

<div style="margin-top:35px;">

    <h3 style="color:#17233d; margin-bottom:15px;">
        Booking Status Summary
    </h3>

    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
        gap:20px;
    ">

        <div style="background:#fff4df; padding:22px; border-radius:10px;">
            <h3 style="color:#d18a16;">{{ $pendingBookings }}</h3>
            <p>Pending Bookings</p>
        </div>

        <div style="background:#e8f8ee; padding:22px; border-radius:10px;">
            <h3 style="color:#269653;">{{ $acceptedBookings }}</h3>
            <p>Accepted Bookings</p>
        </div>

        <div style="background:#ffecec; padding:22px; border-radius:10px;">
            <h3 style="color:#dc4444;">{{ $rejectedBookings }}</h3>
            <p>Rejected Bookings</p>
        </div>

        <div style="background:#e8f5ff; padding:22px; border-radius:10px;">
            <h3 style="color:#1684c7;">{{ $completedBookings }}</h3>
            <p>Completed Bookings</p>
        </div>

    </div>

</div>


<div style="margin-top:35px;">

    <h3 style="color:#17233d; margin-bottom:15px;">
        Recent Bookings
    </h3>

    <div style="overflow-x:auto; background:#fff; border-radius:10px;">

        <table style="width:100%; border-collapse:collapse;">

            <tr style="background:#f0ebff; text-align:left;">
                <th style="padding:12px;">Customer</th>
                <th style="padding:12px;">Vendor</th>
                <th style="padding:12px;">Event Name</th>
                <th style="padding:12px;">Event Date</th>
                <th style="padding:12px;">Status</th>
            </tr>

            @forelse($recentBookings as $booking)
                <tr style="border-top:1px solid #eee;">

                    <td style="padding:12px;">
                        {{ $userNames[$booking->customer_id] ?? '—' }}
                    </td>

                    <td style="padding:12px;">
                        {{ $userNames[$booking->vendor_id] ?? '—' }}
                    </td>

                    <td style="padding:12px;">
                        {{ $booking->event_name }}
                    </td>

                    <td style="padding:12px;">
                        {{ $booking->event_date }}
                    </td>

                    <td style="padding:12px;">
                        {{ ucfirst($booking->status) }}
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding:15px; color:#777;">
                        No recent bookings found.
                    </td>
                </tr>
            @endforelse

        </table>

    </div>

</div>

<!-- Review Status Summary -->

<div style="margin-top:35px;">

    <h3 style="color:#17233d; margin-bottom:15px;">
        Review Status Summary
    </h3>

    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
        gap:20px;
    ">

        <div style="background:#fff4df; padding:22px; border-radius:10px;">
            <h3 style="color:#d18a16;">{{ $pendingReviews }}</h3>
            <p>Pending Reviews</p>
        </div>

        <div style="background:#e8f8ee; padding:22px; border-radius:10px;">
            <h3 style="color:#269653;">{{ $approvedReviews }}</h3>
            <p>Approved Reviews</p>
        </div>

    </div>

</div>


<!-- Recent Reviews -->

<div style="margin-top:35px;">

    <h3 style="color:#17233d; margin-bottom:15px;">
        Recent Customer Reviews
    </h3>

    <div style="overflow-x:auto; background:#fff; border-radius:10px;">

        <table style="width:100%; border-collapse:collapse;">

            <tr style="background:#f0ebff; text-align:left;">
                <th style="padding:12px;">Customer</th>
                <th style="padding:12px;">Vendor</th>
                <th style="padding:12px;">Service</th>
                <th style="padding:12px;">Rating</th>
                <th style="padding:12px;">Review</th>
                <th style="padding:12px;">Status</th>
            </tr>

            @forelse($recentReviews as $review)
                <tr style="border-top:1px solid #eee;">

                    <td style="padding:12px;">
                        {{ $review->customer->name ?? '—' }}
                    </td>

                    <td style="padding:12px;">
                        {{ $review->vendor->name ?? '—' }}
                    </td>

                    <td style="padding:12px;">
                        {{ $review->service->service_name ?? '—' }}
                    </td>

                    <td style="padding:12px; color:#e0a020;">
                        {{ str_repeat('★', (int) $review->rating) }}
                    </td>

                    <td style="padding:12px;">
                        {{ $review->comment }}
                    </td>

                    <td style="padding:12px;">
                        {{ ucfirst($review->status) }}
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:15px; color:#777;">
                        No reviews found.
                    </td>
                </tr>
            @endforelse

        </table>

    </div>

</div>



<div style="margin-top:30px;">
    <h3 style="color:#17233d; margin-bottom:15px;">
        Admin Responsibilities
    </h3>

    <ul style="color:#666; line-height:2; padding-left:20px;">
        <li>Manage customer and vendor accounts.</li>
        <li>Manage service categories and services.</li>
        <li>Monitor customer bookings.</li>
        <li>Manage reviews and feedback.</li>
        <li>View platform reports.</li>
    </ul>
</div>

@endsection
