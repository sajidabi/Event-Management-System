
@extends('customer.layout')

@section('content')

<style>
    .my-bookings-page {
        width: 100%;
    }

    .booking-heading {
        margin-bottom: 25px;
    }

    .booking-heading h2 {
        color: #17233d;
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .booking-heading p {
        color: #777;
        margin: 0;
    }

    .booking-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 14px;
        margin-bottom: 22px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .booking-card-header {
        background: #f8f6ff;
        padding: 18px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        border-bottom: 1px solid #eee;
    }

    .booking-card-header h5 {
        color: #17233d;
        font-size: 18px;
        font-weight: 700;
        margin: 0;
    }

    .booking-status {
        padding: 7px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-accepted {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-rejected {
        background: #f8d7da;
        color: #842029;
    }

    .status-completed {
        background: #cfe2ff;
        color: #084298;
    }

    .status-cancelled {
        background: #e2e3e5;
        color: #41464b;
    }

    .booking-card-body {
        padding: 22px;
    }

    .booking-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 30px;
    }

    .booking-detail {
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 12px;
        min-width: 0;
    }

    .booking-detail small {
        display: block;
        color: #888;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .booking-detail strong {
        color: #26334b;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .booking-message {
        margin-top: 20px;
        padding: 15px;
        background: #f8f6ff;
        border-radius: 9px;
    }

    .booking-message small {
        color: #7655d9;
        font-weight: 700;
    }

    .booking-message p {
        margin: 7px 0 0;
        color: #555;
        overflow-wrap: anywhere;
    }

    .cancel-booking-btn {
        background: #dc3545;
        color: white;
        border: none;
        padding: 9px 17px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .cancel-booking-btn:hover {
        background: #bb2d3b;
    }

    .empty-bookings {
        background: white;
        padding: 55px 20px;
        border-radius: 14px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .empty-bookings h4 {
        color: #17233d;
        font-weight: 700;
    }

    .browse-btn {
        display: inline-block;
        background: #7655d9;
        color: white;
        padding: 11px 23px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        margin-top: 12px;
    }

    .browse-btn:hover {
        background: #6040bd;
        color: white;
    }

    @media(max-width: 650px) {
        .booking-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .booking-card-body {
            padding: 17px;
        }

        .booking-heading h2 {
            font-size: 23px;
        }
    }
</style>

<div class="my-bookings-page">

    <div class="booking-heading">
        <h2>My Bookings</h2>
        <p>Track your event booking requests and their current status.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($bookings->count() > 0)

        @foreach($bookings as $booking)

            <div class="booking-card">

                <div class="booking-card-header">

                    <h5>{{ $booking->event_name }}</h5>

                    <span class="booking-status status-{{ $booking->status }}">
                        {{ $booking->status }}
                    </span>

                    @if($booking->status == 'completed')
                        <a href="{{ route('customer.reviews.create', $booking->id) }}"
                           class="btn btn-primary"
                           style="background:#7655d9; color:white; padding:10px 18px;
                                  border-radius:7px; text-decoration:none; display:inline-block;
                                  margin-top:12px;">
                            Write Review
                        </a>
                    @endif

                    @if(in_array($booking->status, ['pending', 'accepted']))
                        <form action="{{ route('customer.bookings.cancel', $booking->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to cancel this booking?');"
                              style="margin:0;">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="cancel-booking-btn">
                                Cancel Booking
                            </button>
                        </form>
                    @endif

                </div>

                <div class="booking-card-body">

                    <div class="booking-grid">

                        <div class="booking-detail">
                            <small>Event Type</small>
                            <strong>{{ $booking->event_type }}</strong>
                        </div>

                        <div class="booking-detail">
                            <small>Service</small>
                            <strong>{{ $booking->service->service_name ?? 'N/A' }}</strong>
                        </div>

                        <div class="booking-detail">
                            <small>Selected Package</small>
                            <strong>{{ $booking->package->package_name ?? 'No Package Selected' }}</strong>
                        </div>

                        <div class="booking-detail">
                            <small>Vendor</small>
                            <strong>{{ $booking->vendor->vendorProfile->business_name ?? 'N/A' }}</strong>
                        </div>

                        <div class="booking-detail">
                            <small>Event Date</small>
                            <strong>{{ \Carbon\Carbon::parse($booking->event_date)->format('d M, Y') }}</strong>
                        </div>

                        <div class="booking-detail">
                            <small>Event Time</small>
                            <strong>{{ $booking->event_time ? \Carbon\Carbon::parse($booking->event_time)->format('h:i A') : 'Not specified' }}</strong>
                        </div>

                        <div class="booking-detail">
                            <small>Event Location</small>
                            <strong>{{ $booking->event_location }}</strong>
                        </div>

                        <div class="booking-detail">
                            <small>Guest Count</small>
                            <strong>{{ $booking->guest_count ?? 'Not specified' }}</strong>
                        </div>

                    </div>

                    <div class="booking-message">
                        <small>Your Message</small>
                        <p>{{ $booking->message ?? 'No additional message provided.' }}</p>
                    </div>

                </div>

            </div>

        @endforeach

        <div class="mt-4">
            {{ $bookings->links() }}
        </div>

    @else

        <div class="empty-bookings">
            <h4>No Bookings Yet</h4>

            <p class="text-muted">
                You have not submitted any booking requests yet.
            </p>

            <a href="{{ route('customer.services.index') }}"
               class="browse-btn">
                Browse Services
            </a>
        </div>

    @endif

</div>

@endsection
