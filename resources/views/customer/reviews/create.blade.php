
@extends('customer.layout')

@section('content')

<style>
    .review-form-page {
        max-width: 850px;
        margin: auto;
    }

    .review-form-heading {
        margin-bottom: 25px;
    }

    .review-form-heading h2 {
        color: #17233d;
        margin-bottom: 8px;
    }

    .review-form-heading p {
        color: #777;
    }

    .review-form-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.06);
        overflow: hidden;
    }

    .review-form-header {
        background: linear-gradient(135deg, #7655d9, #9b79ed);
        color: white;
        padding: 20px 25px;
    }

    .review-form-body {
        padding: 25px;
    }

    .review-service {
        background: #f7f6fc;
        border-radius: 9px;
        padding: 16px;
        margin-bottom: 22px;
        color: #444;
        line-height: 1.8;
    }

    .review-field {
        margin-bottom: 20px;
    }

    .review-field label {
        display: block;
        font-weight: 600;
        color: #17233d;
        margin-bottom: 8px;
    }

    .review-field select,
    .review-field textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 15px;
        outline: none;
        box-sizing: border-box;
    }

    .review-field select:focus,
    .review-field textarea:focus {
        border-color: #7655d9;
    }

    .review-error {
        color: #dc3545;
        font-size: 13px;
        margin-top: 5px;
    }

    .review-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .review-submit,
    .review-cancel {
        padding: 12px 22px;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        cursor: pointer;
    }

    .review-submit {
        background: #7655d9;
        color: white;
    }

    .review-cancel {
        background: #eee;
        color: #444;
    }

    @media(max-width: 480px) {
        .review-form-body {
            padding: 16px;
        }

        .review-form-header {
            padding: 16px;
        }

        .review-form-heading h2 {
            font-size: 21px;
        }

        .review-actions {
            flex-direction: column;
        }

        .review-submit,
        .review-cancel {
            text-align: center;
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="review-form-page">

    <div class="review-form-heading">
        <h2>Write a Review</h2>
        <p>Share your experience with the vendor and help other customers.</p>
    </div>

    <div class="review-form-card">

        <div class="review-form-header">
            <h3 style="margin:0;">Submit Your Review</h3>
        </div>

        <div class="review-form-body">

            <div class="review-service">
                <strong>Service:</strong>
                {{ $booking->service->service_name ?? 'Service' }}
                <br>

                <strong>Vendor:</strong>
                {{ $booking->vendor->vendorProfile->business_name ?? $booking->vendor->name ?? 'Vendor' }}
                <br>

                <strong>Event:</strong>
                {{ $booking->event_name }}
            </div>

            <form action="{{ route('customer.reviews.store') }}" method="POST">
                @csrf

                <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                <div class="review-field">
                    <label for="rating">Your Rating *</label>

                    <select name="rating" id="rating" required>
                        <option value="">Select Rating</option>
                        <option value="5" {{ old('rating') == 5 ? 'selected' : '' }}>5 - Excellent ★★★★★</option>
                        <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>4 - Very Good ★★★★</option>
                        <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>3 - Good ★★★</option>
                        <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>2 - Fair ★★</option>
                        <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>1 - Poor ★</option>
                    </select>

                    @error('rating')
                        <div class="review-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="review-field">
                    <label for="comment">Your Feedback *</label>

                    <textarea
                        name="comment"
                        id="comment"
                        rows="5"
                        placeholder="Write about your experience..."
                        required
                    >{{ old('comment') }}</textarea>

                    @error('comment')
                        <div class="review-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="review-actions">
                    <button type="submit" class="review-submit">
                        Submit Review
                    </button>

                    <a href="{{ route('customer.bookings.index') }}" class="review-cancel">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
