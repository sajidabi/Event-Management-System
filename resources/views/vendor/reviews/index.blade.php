
@extends('vendor.layout')

@section('content')

<div style="margin-bottom:25px;">
    <h2>Customer Reviews</h2>
    <p style="color:#777;">View ratings and feedback from your customers.</p>
</div>

@if($reviews->count() > 0)

    <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:20px;">

        @foreach($reviews as $review)

            <div style="background:white; border:1px solid #eee; border-radius:10px; padding:20px;">

                <h3 style="margin-bottom:8px;">
                    {{ $review->customer->name ?? 'Customer' }}
                </h3>

                <p style="color:#f5a623; font-size:20px; margin-bottom:10px;">
                    @for($i = 1; $i <= 5; $i++)
                        {{ $i <= $review->rating ? '★' : '☆' }}
                    @endfor
                </p>

                <p style="color:#555; margin-bottom:10px;">
                    <strong>Service:</strong>
                    {{ $review->service->service_name ?? 'Service unavailable' }}
                </p>

                <p style="color:#555; margin-bottom:15px;">
                    {{ $review->comment ?? 'No comment provided.' }}
                </p>

                <span style="background:#eee; padding:6px 12px; border-radius:5px; font-size:13px;">
                    {{ ucfirst($review->status) }}
                </span>

                <p style="color:#999; font-size:12px; margin-top:12px;">
                    {{ $review->created_at?->format('d M Y') }}
                </p>

            </div>

        @endforeach

    </div>

    <div style="margin-top:25px;">
        {{ $reviews->links() }}
    </div>

@else

    <div style="background:#f8f9fc; padding:40px; text-align:center; border-radius:10px;">
        <h3>No Reviews Yet</h3>
        <p style="color:#777; margin-top:10px;">
            Customer reviews will appear here when customers submit them.
        </p>
    </div>

@endif

@endsection
