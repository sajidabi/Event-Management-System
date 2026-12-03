
@extends('customer.layout')

@section('content')

<style>
    /* Booking page only */
    .booking-page {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        color: #17233d;
    }

    .booking-heading {
        margin-bottom: 22px;
    }

    .booking-heading h2 {
        font-size: 25px;
        font-weight: 700;
        color: #17233d;
        margin-bottom: 6px;
    }

    .booking-heading p {
        color: #777;
        font-size: 14px;
        margin: 0;
    }

    .booking-panel {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(23, 35, 61, 0.06);
    }

    .booking-panel-header {
        background: #17233d;
        color: #fff;
        padding: 17px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .booking-panel-header h3 {
        font-size: 17px;
        font-weight: 600;
        margin: 0;
    }

    .booking-panel-body {
        padding: 24px;
    }

    .booking-section {
        margin-bottom: 24px;
    }
        /* Vendor Weekly Availability */
    .availability-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .availability-table th,
    .availability-table td {
        padding: 11px 13px;
        border-bottom: 1px solid #edf0f5;
        text-align: left;
    }

    .availability-table th {
        background: #f7f5ff;
        color: #17233d;
        font-weight: 700;
    }

    .availability-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .availability-status.available {
        background: #e5f7ed;
        color: #198754;
    }

    .availability-status.unavailable {
        background: #fde8e8;
        color: #dc3545;
    }

    .availability-note {
        color: #777;
        font-size: 12px;
        margin-top: 12px;
    }

    @media(max-width: 650px) {
        .availability-table th,
        .availability-table td {
            padding: 9px 7px;
            font-size: 11px;
        }
    }

    .booking-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #17233d;
        padding-bottom: 11px;
        margin-bottom: 17px;
        border-bottom: 1px solid #e9ebf1;
    }

    .selected-service {
        background: #f7f5ff;
        border: 1px solid #e7e0ff;
        border-left: 4px solid #7655d9;
        border-radius: 9px;
        padding: 16px 19px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .selected-service h4 {
        color: #17233d;
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 7px;
    }

    .selected-service p {
        color: #626b7b;
        font-size: 13px;
        margin: 3px 0;
    }

    .service-price {
        color: #7655d9 !important;
        font-size: 16px !important;
        font-weight: 700;
    }

    .booking-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        column-gap: 22px;
        row-gap: 17px;
    }

    .booking-field {
        min-width: 0;
    }

    .booking-field.full-width {
        grid-column: 1 / -1;
    }

    .booking-field label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #17233d;
        margin-bottom: 7px;
    }

    .booking-field label span {
        color: #dc3545;
    }

    .booking-field label small {
        color: #858b98;
        font-weight: 400;
        font-size: 11px;
    }

    .booking-field input,
    .booking-field select,
    .booking-field textarea {
        width: 100%;
        border: 1px solid #dfe3eb;
        border-radius: 7px;
        background: #fff;
        color: #17233d;
        font-size: 13px;
        padding: 10px 12px;
        outline: none;
        transition: 0.2s;
    }

    .booking-field input,
    .booking-field select {
        height: 43px;
    }

    .booking-field textarea {
        min-height: 95px;
        resize: vertical;
    }

    .booking-field input:focus,
    .booking-field select:focus,
    .booking-field textarea:focus {
        border-color: #7655d9;
        box-shadow: 0 0 0 3px rgba(118, 85, 217, 0.10);
    }

    .booking-field input::placeholder,
    .booking-field textarea::placeholder {
        color: #a0a5af;
    }

    .field-error {
        display: block;
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
    }

    .booking-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 19px;
        margin-top: 22px;
        border-top: 1px solid #edf0f5;
    }

    .booking-submit,
    .booking-cancel {
        display: inline-block;
        padding: 11px 21px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: 0.2s;
    }

    .booking-submit {
        background: #7655d9;
        color: #fff;
        border: 1px solid #7655d9;
    }

    .booking-submit:hover {
        background: #6242c0;
        border-color: #6242c0;
    }

    .booking-cancel {
        background: #f0f1f5;
        color: #17233d;
        border: 1px solid #e3e5eb;
    }

    .booking-cancel:hover {
        background: #e2e4eb;
        color: #17233d;
    }

    @media(max-width: 650px) {
        .booking-panel-body {
            padding: 17px;
        }

        .booking-grid {
            grid-template-columns: 1fr;
            row-gap: 14px;
        }

        .booking-field.full-width {
            grid-column: auto;
        }

        .selected-service {
            align-items: flex-start;
            flex-direction: column;
        }

        .booking-actions {
            flex-direction: column;
        }

        .booking-submit,
        .booking-cancel {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="booking-page">

    <div class="booking-heading">
        <h2>Book a Service</h2>
        <p>Provide your event information to send a booking request to the vendor.</p>
    </div>

    <div class="booking-panel">

        <div class="booking-panel-header">
            <h3>Event Booking Form</h3>
        </div>

        <div class="booking-panel-body">

            <!-- Selected Service -->
            <div class="booking-section">

                <h4 class="booking-section-title">Selected Service</h4>

                <div class="selected-service">
                    <div>
                        <h4>{{ $service->service_name }}</h4>

                        <p>
                            <strong>Vendor:</strong>
                            {{ $service->vendor->vendorProfile->business_name ?? $service->vendor->name }}
                        </p>
                    </div>

                    <div>
                        <p class="service-price">
                            Rs. {{ number_format($service->price, 2) }}
                        </p>
                    </div>
                </div>

            </div>
                        <!-- Vendor Weekly Availability -->
            <div class="booking-section">

                <h4 class="booking-section-title">Vendor Weekly Availability</h4>

                <div style="overflow-x: auto;">
                    <table class="availability-table">
                        <thead>
                            <tr>
                                <th>Day</th>
                                <th>Status</th>
                                <th>Working Hours</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)

                                @php
                                    $dayAvailability = $availabilities->get($day);
                                @endphp

                                <tr>
                                    <td><strong>{{ $day }}</strong></td>

                                    <td>
                                        @if($dayAvailability && $dayAvailability->is_available)
                                            <span class="availability-status available">
                                                Available
                                            </span>
                                        @else
                                            <span class="availability-status unavailable">
                                                Unavailable
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($dayAvailability && $dayAvailability->is_available)
                                            {{ date('h:i A', strtotime($dayAvailability->start_time)) }}
                                            -
                                            {{ date('h:i A', strtotime($dayAvailability->end_time)) }}
                                        @else
                                            Not Working
                                        @endif
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>
                    </table>
                </div>

                <p class="availability-note">
                    Please select an event date and time within the vendor's available working schedule.
                </p>

            </div>

            <form action="{{ route('customer.bookings.store') }}" method="POST">
                @csrf

                <input type="hidden" name="service_id" value="{{ $service->id }}">

                <div class="booking-section">

                    <h4 class="booking-section-title">Event Information</h4>

                    <div class="booking-grid">

                        <div class="booking-field">
                            <label>Event Name <span>*</span></label>
                            <input type="text"
                                   name="event_name"
                                   value="{{ old('event_name') }}"
                                   placeholder="e.g. Sara's Wedding"
                                   required>
                            @error('event_name')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="booking-field">
                            <label>Event Type <span>*</span></label>
                            <select name="event_type" required>
                                <option value="">Select Event Type</option>
                                @foreach(['Wedding', 'Walima', 'Mehndi', 'Birthday', 'Engagement', 'Bridal Shower', 'Baby Shower', 'Other'] as $type)
                                    <option value="{{ $type }}" {{ old('event_type') == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                            @error('event_type')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="booking-field">
                            <label>Select Package <small>(Optional)</small></label>
                            <select name="package_id">
                                <option value="">No Package Selected</option>
                                @foreach($packages as $package)
                                    <option value="{{ $package->id }}" {{ old('package_id') == $package->id ? 'selected' : '' }}>
                                        {{ $package->package_name }} - Rs. {{ number_format($package->price, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('package_id')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="booking-field">
                            <label>Event Date <span>*</span></label>
                            <input type="date"
                                   name="event_date"
                                   value="{{ old('event_date') }}"
                                   min="{{ date('Y-m-d') }}"
                                   required>
                            @error('event_date')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="booking-field">
                            <label>Event Time <small>(Optional)</small></label>
                            <input type="time"
                                   name="event_time"
                                   value="{{ old('event_time') }}">
                            @error('event_time')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="booking-field">
                            <label>Guest Count <small>(Optional)</small></label>
                            <input type="number"
                                   name="guest_count"
                                   value="{{ old('guest_count') }}"
                                   min="1"
                                   placeholder="Number of guests">
                            @error('guest_count')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="booking-field full-width">
                            <label>Event Location <span>*</span></label>
                            <input type="text"
                                   name="event_location"
                                   value="{{ old('event_location') }}"
                                   placeholder="Enter event address or location"
                                   required>
                            @error('event_location')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="booking-field full-width">
                            <label>Additional Details <small>(Optional)</small></label>
                            <textarea name="message"
                                      placeholder="Describe your event or decoration requirements...">{{ old('message') }}</textarea>
                            @error('message')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                </div>

                <div class="booking-actions">

                    <a href="{{ route('customer.services.index') }}"
                       class="booking-cancel">
                        Cancel
                    </a>

                    <button type="submit" class="booking-submit">
                        Submit Booking
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
