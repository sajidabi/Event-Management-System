
@extends('customer.layout')

@section('content')

<style>
    .dashboard-stats > div {
        min-width: 0;
    }

    .dashboard-section {
        min-width: 0;
    }

    .dashboard-section table {
        min-width: 650px;
    }

    .booking-heading {
        flex-wrap: wrap;
    }

    .activity-item {
        min-width: 0;
    }

    @media (max-width: 600px) {
        .dashboard-stats > div {
            padding: 18px !important;
        }

        .dashboard-section {
            padding: 16px !important;
        }

        .booking-heading {
            align-items: flex-start !important;
        }

        .booking-heading h3 {
            font-size: 18px;
        }

        .activity-item {
            flex-wrap: wrap;
            align-items: flex-start !important;
        }

        .activity-item > div:nth-child(2) {
            min-width: 0;
        }

        .activity-item > span {
            margin-left: 55px;
        }
    }
</style>


<h2 style="color:#17233d; margin-bottom:10px;">
    My Dashboard
</h2>

<p style="color:#777; margin-bottom:25px;">
    Manage your event planning activities from here.
</p>

<div class="dashboard-stats" style="
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:20px;
">

    <div style="background:#f0ebff; padding:25px; border-radius:10px;">
        <h3 style="color:#7655d9;">{{ $totalBookings }}</h3>
        <p>Total Bookings</p>
    </div>

    <div style="background:#e8f5ff; padding:25px; border-radius:10px;">
        <h3 style="color:#1684c7;">{{ $pendingBookings }}</h3>
        <p>Pending Bookings</p>
    </div>

    <div style="background:#e8f8ee; padding:25px; border-radius:10px;">
        <h3 style="color:#269653;">{{ $acceptedBookings }}</h3>
        <p>Accepted Bookings</p>
    </div>

    <div style="background:#fff0e8; padding:25px; border-radius:10px;">
        <h3 style="color:#e07835;">{{ $completedBookings }}</h3>
        <p>Completed Events</p>
    </div>

</div>

<div style="margin-top:30px;">
    <h3 style="color:#17233d; margin-bottom:15px;">
        Start Planning Your Event
    </h3>

    <p style="color:#777; margin-bottom:20px;">
        Find professional vendors and book services for your special occasion.
    </p>

    <a href="{{ route('customer.services.index') }}"
   style="
    display:inline-block;
    background:#7655d9;
    color:white;
    padding:12px 22px;
    border-radius:7px;
    text-decoration:none;
   ">
    Browse Services
</a>
</div>
<div class="dashboard-section" style="
    background:white;
    padding:25px;
    border-radius:12px;
    margin-top:30px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
">

    <div class="booking-heading" style="
    display:flex;
    justify-content:space-between;
        align-items:center;
        margin-bottom:20px;
        gap:15px;
    ">
        <h3 style="color:#17233d; margin:0;">
            Recent Bookings
        </h3>

        <a href="{{ route('customer.bookings.index') }}"
           style="
            background:#7655d9;
            color:white;
            padding:9px 16px;
            border-radius:7px;
            text-decoration:none;
            font-size:13px;
           ">
            View All Bookings
        </a>
    </div>

    <div style="overflow-x:auto;">

        <table style="width:100%; border-collapse:collapse;">

            <thead>
                <tr style="background:#f8f7fc; text-align:left;">
                    <th style="padding:14px;">Vendor</th>
                    <th style="padding:14px;">Service</th>
                    <th style="padding:14px;">Event Type</th>
                    <th style="padding:14px;">Event Date</th>
                    <th style="padding:14px;">Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($recentBookings as $booking)

                    <tr style="border-bottom:1px solid #eee;">

                        <td style="padding:14px;">
                            {{ $booking->vendor->vendorProfile->business_name ?? 'Vendor' }}
                        </td>

                        <td style="padding:14px;">
                            {{ $booking->service->service_name ?? 'N/A' }}
                        </td>

                        <td style="padding:14px;">
                            {{ $booking->event_type }}
                        </td>

                        <td style="padding:14px;">
                            {{ \Carbon\Carbon::parse($booking->event_date)->format('d M, Y') }}
                        </td>

                        <td style="padding:14px;">
                            <span style="
                                padding:6px 12px;
                                border-radius:20px;
                                font-size:12px;
                                font-weight:600;
                                background:
                                {{ $booking->status == 'pending' ? '#fff3cd' :
                                   ($booking->status == 'accepted' ? '#d4edda' :
                                   ($booking->status == 'rejected' ? '#f8d7da' :
                                   ($booking->status == 'completed' ? '#d1ecf1' : '#e2e3e5'))) }};
                                color:
                                {{ $booking->status == 'pending' ? '#856404' :
                                   ($booking->status == 'accepted' ? '#155724' :
                                   ($booking->status == 'rejected' ? '#721c24' :
                                   ($booking->status == 'completed' ? '#0c5460' : '#383d41'))) }};
                            ">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5"
                            style="padding:25px; text-align:center; color:#888;">
                            No bookings found yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>
<div class="dashboard-section" style="
    background:white;
    padding:25px;
    border-radius:12px;
    margin-top:30px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
">

    <h3 style="color:#17233d; margin-bottom:20px;">
        Recent Activity
    </h3>

    @forelse($recentActivities as $activity)

        <div class="activity-item" style="
    display:flex;
    align-items:center;
            gap:15px;
            padding:15px 0;
            border-bottom:1px solid #eee;
        ">

            <div style="
                width:40px;
                height:40px;
                background:#eee8ff;
                color:#7655d9;
                border-radius:50%;
                display:flex;
                align-items:center;
                justify-content:center;
                font-weight:bold;
            ">
                ✓
            </div>

            <div style="flex:1;">

                <strong style="color:#17233d;">
                    {{ $activity->vendor->vendorProfile->business_name ?? 'Vendor' }}
                </strong>

                <p style="color:#666; margin:5px 0;">
                    Your {{ $activity->event_type }} booking for
                    {{ $activity->service->service_name ?? 'Service' }}
                    is {{ $activity->status }}.
                </p>

                <small style="color:#999;">
                    {{ $activity->updated_at->format('d M, Y h:i A') }}
                </small>

            </div>

            <span style="
                padding:6px 12px;
                border-radius:20px;
                font-size:12px;
                font-weight:600;
                background:
                {{ $activity->status == 'pending' ? '#fff3cd' :
                   ($activity->status == 'accepted' ? '#d4edda' :
                   ($activity->status == 'rejected' ? '#f8d7da' :
                   ($activity->status == 'completed' ? '#d1ecf1' : '#e2e3e5'))) }};
                color:
                {{ $activity->status == 'pending' ? '#856404' :
                   ($activity->status == 'accepted' ? '#155724' :
                   ($activity->status == 'rejected' ? '#721c24' :
                   ($activity->status == 'completed' ? '#0c5460' : '#383d41'))) }};
            ">
                {{ ucfirst($activity->status) }}
            </span>

        </div>

    @empty

        <p style="text-align:center; color:#888; padding:20px;">
            No recent activities yet.
        </p>

    @endforelse

</div>

@endsection
