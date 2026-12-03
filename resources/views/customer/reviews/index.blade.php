
@extends('customer.layout')

@section('content')

<style>
    .reviews-heading {
        margin-bottom: 25px;
    }

    .reviews-heading h2 {
        color: #17233d;
        margin-bottom: 8px;
    }

    .reviews-heading p {
        color: #777;
    }

    .review-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 18px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.04);
    }

    .review-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .review-top h3 {
        color: #17233d;
        font-size: 18px;
        margin: 0;
    }

    .review-stars {
        color: #f5a623;
        font-size: 20px;
        letter-spacing: 2px;
    }

    .review-details {
        color: #666;
        line-height: 1.8;
        margin-bottom: 12px;
    }

    .review-comment {
        background: #f7f6fc;
        padding: 14px;
        border-radius: 8px;
        color: #444;
        overflow-wrap: anywhere;
    }

    .review-status {
        display: inline-block;
        padding: 6px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-approved {
        background: #d4edda;
        color: #155724;
    }

    .status-rejected {
        background: #f8d7da;
        color: #721c24;
    }

    .empty-reviews {
        text-align: center;
        padding: 45px 20px;
        background: #fff;
        border-radius: 12px;
        color: #777;
    }

    @media(max-width: 480px) {
        .reviews-heading h2 {
            font-size: 21px;
        }

        .review-card {
            padding: 16px;
        }

        .review-top h3 {
            font-size: 16px;
        }

        .review-stars {
            font-size: 18px;
        }
    }
</style>

<div class="reviews-heading">
    <h2>My Reviews</h2>
    <p>View all your submitted reviews and ratings.</p>
</div>

@if(session('success'))
    <div style="background:#d4edda;color:#155724;padding:12px;border-radius:8px;margin-bottom:18px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background:#f8d7da;color:#721c24;padding:12px;border-radius:8px;margin-bottom:18px;">
        {{ session('error') }}
    </div>
@endif

@if($reviews->count() > 0)

    @foreach($reviews as $review)

        <div class="review-card">

            <div class="review-top">
                <h3>{{ $review->service->service_name ?? 'Service' }}</h3>

                <span class="review-status status-{{ $review->status }}">
                    {{ $review->status }}
                </span>
            </div>

            <div class="review-details">
                <strong>Vendor:</strong>
                {{ $review->vendor->vendorProfile->business_name ?? $review->vendor->name ?? 'Vendor' }}
            </div>

            <div class="review-details">
                <strong>Rating:</strong>

                <span class="review-stars">
                    @for($i = 1; $i <= 5; $i++)
                        {{ $i <= $review->rating ? '★' : '☆' }}
                    @endfor
                </span>
            </div>

            <div class="review-comment">
                <strong>Your Comment:</strong>
                <p style="margin:8px 0 0;">
                    {{ $review->comment }}
                </p>
            </div>

            <small style="display:block;color:#888;margin-top:12px;">
                Submitted: {{ $review->created_at->format('d M, Y') }}
            </small>

        </div>

    @endforeach

    <div style="margin-top:20px;">
        {{ $reviews->links() }}
    </div>

@else

    <div class="empty-reviews">
        <h3>No Reviews Yet</h3>
        <p>You have not submitted any reviews yet.</p>
    </div>

@endif

@endsection
