
@extends('vendor.layout')

@section('title', 'Vendor Dashboard')

@section('page-heading', 'Dashboard Overview')

@section('content')

<style>
    .welcome {
        margin-bottom: 25px;
    }

    .welcome h2 {
        color: #17233d;
        margin-bottom: 8px;
    }

    .welcome p {
        color: #777;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .card {
        background: white;
        padding: 25px 20px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .card h3 {
        color: #777;
        font-size: 15px;
        margin-bottom: 15px;
    }

    .card h1 {
        color: #7655d9;
        font-size: 30px;
    }

    .section {
        background: white;
        padding: 25px;
        border-radius: 12px;
        margin-bottom: 25px;
    }

    .section h3 {
        margin-bottom: 20px;
        color: #17233d;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    th {
        color: #555;
        background: #f8f7fc;
    }

    .empty {
        text-align: center;
        color: #888;
        padding: 25px;
    }

    @media(max-width: 1000px) {
        .cards {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 600px) {
        .cards {
            grid-template-columns: 1fr;
        }
    }
    /* Booking Status Badges */
.status-badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-accepted {
    background: #d4edda;
    color: #155724;
}

.status-rejected {
    background: #f8d7da;
    color: #721c24;
}

.status-completed {
    background: #d1ecf1;
    color: #0c5460;
}

.status-cancelled {
    background: #e2e3e5;
    color: #383d41;
}
.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    gap: 15px;
}

.section-heading h3 {
    margin: 0;
    color: #17233d;
    font-size: 20px;
    font-weight: 700;
}

.view-all-btn {
    background: #7655d9;
    color: white;
    padding: 9px 18px;
    border-radius: 7px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: 0.3s;
}

.view-all-btn:hover {
    background: #5d3db8;
    color: white;
}
.activity-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    border-bottom: 1px solid #eee;
}

.activity-icon {
    width: 40px;
    height: 40px;
    background: #eee8ff;
    color: #7655d9;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.activity-details {
    flex: 1;
}

.activity-details strong {
    color: #17233d;
}

.activity-details p {
    color: #666;
    margin: 5px 0;
}

.activity-details small {
    color: #999;
}

@media(max-width: 600px) {
    .activity-item {
        flex-wrap: wrap;
    }
}
/* My Services Design */

.services-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.service-card {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 12px;
    overflow: hidden;
    transition: 0.3s;
}

.service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 18px rgba(0,0,0,0.08);
}

.service-image {
    width: 100%;
    height: 160px;
    object-fit: cover;
}

.service-placeholder {
    height: 160px;
    background: #eee8ff;
    color: #7655d9;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}

.service-info {
    padding: 18px;
}

.service-info h4 {
    color: #17233d;
    font-size: 17px;
    margin-bottom: 8px;
}

.service-info p {
    color: #777;
    margin-bottom: 12px;
}

.service-info h3 {
    color: #7655d9;
    font-size: 19px;
    margin-bottom: 12px;
}

@media(max-width: 1000px) {
    .services-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 600px) {
    .services-grid {
        grid-template-columns: 1fr;
    }
}
/* Dashboard Responsive Design */

@media(max-width: 768px) {

    .cards {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .card {
        padding: 18px 12px;
    }

    .card h1 {
        font-size: 25px;
    }

    .section {
        padding: 15px;
        overflow-x: auto;
    }

    .section-heading {
        flex-wrap: wrap;
    }

    .services-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .activity-item {
        flex-wrap: wrap;
    }
}

@media(max-width: 480px) {

    .cards {
        grid-template-columns: 1fr;
    }

    .services-grid {
        grid-template-columns: 1fr;
    }

    .welcome h2 {
        font-size: 20px;
    }

    .section-heading h3 {
        font-size: 18px;
    }

    table {
        min-width: 550px;
    }

    .view-all-btn {
        padding: 8px 12px;
        font-size: 12px;
    }
}
</style>


<div class="welcome">

    <div style="display: flex; align-items: center; gap: 20px;">

        @if($profile && $profile->profile_image)
            <img src="{{ asset('storage/' . $profile->profile_image) }}"
                 alt="Business Image"
                 style="width: 90px; height: 90px; object-fit: cover; border-radius: 50%;">
        @else
            <div style="width: 90px; height: 90px; background: #e9e3fa; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <span style="font-size: 30px; color: #7655d9;">V</span>
            </div>
        @endif

        <div>
            <h2>Welcome, {{ $profile?->business_name ?? 'Vendor' }}!</h2>

            <p>
                Manage your event services and booking requests from here.
            </p>

            @if($profile)
                <p>
                    {{ $profile->address }}
                </p>
            @endif
        </div>

    </div>

</div>


<div class="cards">

    <div class="card">
        <h3>Total Services</h3>
        <h1>{{ $totalServices }}</h1>
    </div>

    <div class="card">
        <h3>Total Bookings</h3>
        <h1>{{ $totalBookings }}</h1>
    </div>

    <div class="card">
        <h3>Pending Requests</h3>
        <h1>{{ $pendingBookings }}</h1>
    </div>

    <div class="card">
        <h3>Completed Events</h3>
        <h1>{{ $completedBookings }}</h1>
    </div>

</div>

<div class="section">

    <div class="section-heading">
    <h3>Recent Booking Requests</h3>

    <a href="{{ route('vendor.bookings.index') }}" class="view-all-btn">
        View All Bookings
    </a>
</div>

    <table>
        <thead>
            <tr>
                <th>Customer</th>
                <th>Event Type</th>
                <th>Event Date</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
    @forelse($recentBookings as $booking)
        <tr>
            <td>{{ $booking->customer->name ?? 'N/A' }}</td>

            <td>{{ $booking->event_type }}</td>

            <td>
                {{ \Carbon\Carbon::parse($booking->event_date)->format('d M, Y') }}
            </td>

            <td>
    <span class="status-badge status-{{ $booking->status }}">
        {{ ucfirst($booking->status) }}
    </span>
</td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="empty">
                No booking requests yet.
            </td>
        </tr>
    @endforelse
</tbody>
    </table>

</div>
<div class="section">

    <h3>Recent Activity</h3>

    <div class="activity-list">

        @forelse($recentActivities as $activity)

            <div class="activity-item">

                <div class="activity-icon">
                    <span>●</span>
                </div>

                <div class="activity-details">

                    <strong>
                        {{ $activity->customer->name ?? 'Customer' }}
                    </strong>

                    <p>
                        {{ $activity->event_type }} booking request
                        for {{ $activity->service->service_name ?? 'Service' }}
                    </p>

                    <small>
                        {{ ucfirst($activity->status) }}
                        -
                        {{ $activity->updated_at->format('d M, Y h:i A') }}
                    </small>

                </div>

                <span class="status-badge status-{{ $activity->status }}">
                    {{ ucfirst($activity->status) }}
                </span>

            </div>

        @empty

            <p class="empty">No recent activities yet.</p>

        @endforelse

    </div>

</div>

<div class="section">

    <div class="section-heading">
        <h3>My Services</h3>

        <a href="{{ route('vendor.services.index') }}" class="view-all-btn">
            View All Services
        </a>
    </div>

    <div class="services-grid">

        @forelse($vendorServices as $service)

            <div class="service-card">

                @if($service->service_image)
                    <img
                        src="{{ asset('storage/' . $service->service_image) }}"
                        alt="{{ $service->service_name }}"
                        class="service-image"
                    >
                @else
                    <div class="service-placeholder">
                        No Image
                    </div>
                @endif

                <div class="service-info">

                    <h4>{{ $service->service_name }}</h4>

                    <p>{{ $service->category }}</p>

                    <h3>Rs. {{ number_format($service->price, 2) }}</h3>

                    <span class="status-badge"
                          style="{{ $service->status == 'active' ? 'background:#d4edda;color:#155724;' : 'background:#f8d7da;color:#721c24;' }}">
                        {{ ucfirst($service->status) }}
                    </span>

                </div>

            </div>

        @empty

            <p class="empty">You have not added any services yet.</p>

        @endforelse

    </div>

</div>

@endsection
