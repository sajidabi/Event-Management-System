
@extends('admin.layout')

@section('content')

<style>

.review-action-btn {
    width: 110px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-sizing: border-box;
    border: none;
    border-radius: 5px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-align: center;
}

.review-action-form {
    margin: 0 0 8px 0;
}

    @media (max-width: 768px) {
        .review-table,
        .review-table tbody,
        .review-table tr,
        .review-table td {
            display: block;
            width: 100%;
        }

        .review-table tr:first-child {
            display: none;
        }

        .review-table tr {
            border: 1px solid #e5e0f5;
            border-radius: 10px;
            margin-bottom: 12px;
            padding: 6px 4px;
        }

        .review-table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .review-table td::before {
            content: attr(data-label);
            font-weight: bold;
            color: #17233d;
        }
    }
</style>

<h2 style="color:#17233d; margin-bottom:10px;">Manage Reviews</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

@if($errors->any())
    <p style="color:red;">{{ $errors->first() }}</p>
@endif

<form method="GET"
      action="{{ route('admin.reviews.index') }}"
      style="margin-bottom:20px;">

    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="Search in comments..."
           style="padding:10px; width:300px; max-width:100%; border:1px solid #ccc; border-radius:7px;">

    <button type="submit"
            style="padding:10px 18px; background:#7655d9; color:#fff; border:none; border-radius:7px;">
        Search
    </button>
</form>

<table class="review-table"
       style="width:100%; border-collapse:collapse; background:#fff;">

    <tr style="background:#f0ebff; text-align:left;">
        <th style="padding:10px;">Customer</th>
        <th style="padding:10px;">Vendor</th>
        <th style="padding:10px;">Service</th>
        <th style="padding:10px;">Rating</th>
        <th style="padding:10px;">Status</th>
        <th style="padding:10px;">Comment</th>
        <th style="padding:10px;">Date</th>
        <th style="padding:10px;">Actions</th>
    </tr>

    @forelse($reviews as $review)

        <tr style="border-top:1px solid #eee;">

            <td data-label="Customer" style="padding:10px;">
                {{ $userNames[$review->customer_id] ?? '—' }}
            </td>

            <td data-label="Vendor" style="padding:10px;">
                {{ $userNames[$review->vendor_id] ?? '—' }}
            </td>

            <td data-label="Service" style="padding:10px;">
                {{ $serviceNames[$review->service_id] ?? '—' }}
            </td>

            <td data-label="Rating" style="padding:10px;">
    <span style="color:#FFC107; font-size:20px;">
        {{ str_repeat('★', $review->rating) }}
    </span>
</td>

            <td data-label="Status" style="padding:10px;">
                <span style="
                    padding:5px 10px;
                    border-radius:5px;
                    background:{{ $review->status == 'pending' ? '#fff3cd' : ($review->status == 'approved' ? '#d4edda' : '#f8d7da') }};
                    color:#333;
                ">
                    {{ ucfirst($review->status ?? 'Pending') }}
                </span>
            </td>

            <td data-label="Comment" style="padding:10px;">
                {{ $review->comment ?? '—' }}
            </td>

            <td data-label="Date" style="padding:10px;">
                {{ $review->created_at->format('d M Y') }}
            </td>

           
<td data-label="Actions" style="padding:10px;">

    {{-- Approve --}}
    @if($review->status != 'approved')
        <form method="POST" action="{{ route('admin.reviews.updateStatus', $review) }}"
              style="margin-bottom:8px;">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="approved">

            <button type="submit"
                    style="width:85px; height:34px; background:#198754; color:white; border:none; padding:6px 10px; border-radius:5px; cursor:pointer;">
                Approve
            </button>
        </form>
    @endif

    {{-- Reject --}}
    @if($review->status != 'rejected')
        <form method="POST" action="{{ route('admin.reviews.updateStatus', $review) }}"
              style="margin-bottom:8px;">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="rejected">

            <button type="submit"
                    style="width:85px; height:34px; background:#dc3545; color:white; border:none; padding:6px 10px; border-radius:5px; cursor:pointer;">
                Reject
            </button>
        </form>
    @endif

    {{-- Pending --}}
    @if($review->status != 'pending')
        <form method="POST" action="{{ route('admin.reviews.updateStatus', $review) }}"
              style="margin-bottom:8px;">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="pending">

            <button type="submit"
                    style="width:85px; height:34px; background:#ffc107; color:white; border:none; padding:6px 10px; border-radius:5px; cursor:pointer;">
                Pending
            </button>
        </form>
    @endif

    {{-- Delete --}}
    <form method="POST"
          action="{{ route('admin.reviews.destroy', $review) }}"
          onsubmit="return confirm('Delete this review?')"
          style="margin-bottom:8px;">

        @csrf
        @method('DELETE')

        <button type="submit"
                style="width:85px; height:34px; background:#17233d; color:white; border:none; padding:6px 10px; border-radius:5px; cursor:pointer;">
            Delete
        </button>
    </form>

</td>


        </tr>

    @empty

        <tr>
            <td colspan="8" style="padding:10px; color:#777;">
                No reviews found.
            </td>
        </tr>

    @endforelse

</table>

<div style="margin-top:15px;">
    {{ $reviews->links() }}
</div>

@endsection
