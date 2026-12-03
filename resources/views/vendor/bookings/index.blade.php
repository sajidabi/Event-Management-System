
@extends('vendor.layout')

@section('content')

<style>
    .booking-page {
        width: 100%;
    }

    .booking-page-header {
        margin-bottom: 25px;
    }

    .booking-page-header h2 {
        color: #17233d;
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .booking-page-header p {
        color: #777;
        margin: 0;
    }

    .booking-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 13px;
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

    .booking-section-title {
        color: #7655d9;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .booking-details-grid {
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

    .booking-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #eee;
    }

    .booking-action-btn {
        border: none;
        padding: 10px 22px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .accept-btn {
        background: #7655d9;
        color: #fff;
    }

    .accept-btn:hover {
        background: #6040bd;
    }

    .reject-btn {
        background: #fff;
        color: #dc3545;
        border: 1px solid #dc3545;
    }

    .reject-btn:hover {
        background: #dc3545;
        color: #fff;
    }

    .no-action {
        color: #888;
        font-size: 13px;
    }

    .empty-bookings {
        background: #fff;
        padding: 55px 20px;
        border-radius: 13px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .empty-bookings h4 {
        color: #17233d;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .empty-bookings p {
        color: #777;
        margin: 0;
    }

    @media(max-width: 650px) {
        .booking-details-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .booking-card-body {
            padding: 17px;
        }

        .booking-page-header h2 {
            font-size: 23px;
        }
    }
</style>

<div class="booking-page">

    <div class="booking-page-header">
        <h2>Booking Requests</h2>
        <p>Manage and respond to your customer event booking requests.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($bookings->count() > 0)

        @foreach($bookings as $booking)

            <div class="booking-card">

                <div class="booking-card-header">
                    <h5>{{ $booking->event_name }}</h5>

                    <span class="booking-status status-{{ $booking->status }}">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>

                <div class="booking-card-body">

                    <div class="booking-section-title">
                        CUSTOMER & SERVICE DETAILS
                    </div>

                    <div class="booking-details-grid">

                        <div class="booking-detail">
                            <small>Customer Name</small>
                            <strong>{{ $booking->customer->name ?? 'N/A' }}</strong>
                        </div>

                        <div class="booking-detail">
                            <small>Service Name</small>
                            <strong>{{ $booking->service->service_name ?? 'N/A' }}</strong>
                        </div>

                        <div class="booking-detail">
                            <small>Selected Package</small>
                            <strong>{{ $booking->package->package_name ?? 'No Package' }}</strong>
                        </div>

                        <div class="booking-detail">
                            <small>Event Type</small>
                            <strong>{{ $booking->event_type }}</strong>
                        </div>

                        <div class="booking-detail">
                            <small>Event Date</small>
                            <strong>{{ \Carbon\Carbon::parse($booking->event_date)->format('d M, Y') }}</strong>
                        </div>

                        <div class="booking-detail">
                            <small>Event Time</small>
                            <strong>
                                {{ $booking->event_time ? \Carbon\Carbon::parse($booking->event_time)->format('h:i A') : 'Not specified' }}
                            </strong>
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

                    @if($booking->message)
                        <div class="booking-detail mt-4">
                            <small>Customer Message</small>
                            <strong>{{ $booking->message }}</strong>
                        </div>
                    @endif

                    <div class="booking-actions">

                        @if($booking->status == 'pending')

                            <form action="{{ route('vendor.bookings.accept', $booking->id) }}"
                                  method="POST">
                                @csrf
                                <button type="submit"
                                        class="booking-action-btn accept-btn">
                                    Accept Booking
                                </button>
                            </form>

                            <form action="{{ route('vendor.bookings.reject', $booking->id) }}"
                                  method="POST">
                                @csrf
                                <button type="submit"
                                        class="booking-action-btn reject-btn">
                                    Reject Booking
                                </button>
                            </form>

                        @else

                            <span class="no-action">
                                No further action available.
                            </span>

                        @endif
                        @if($booking->status == 'accepted')
                            <form action="{{ route('vendor.bookings.complete', $booking->id) }}"
                              method="POST"
                             style="margin-top:10px;">
                            @csrf

                       <button type="submit"
                       style="background:#198754; color:white; padding:10px 16px;
                       border:none; border-radius:7px; cursor:pointer;">
                        Mark as Completed
                        </button>
                        </form>
                        @endif

                    </div>

                </div>

            </div>

        @endforeach

        <div class="mt-3">
            {{ $bookings->links() }}
        </div>

    @else

        <div class="empty-bookings">
            <h4>No Booking Requests Yet</h4>
            <p>When customers book your services, their requests will appear here.</p>
        </div>

    @endif

</div>

@endsection
