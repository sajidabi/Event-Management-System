<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\VendorReview;

class CustomerReviewController extends Controller
{
    // Display customer reviews
    public function index()
    {
        $reviews = VendorReview::with(['vendor', 'service'])
            ->where('customer_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('customer.reviews.index', compact('reviews'));
    }

    // Show review form
    public function create($booking_id)
    {
        $booking = Booking::with(['vendor', 'service'])
            ->where('customer_id', Auth::id())
            ->where('status', 'completed')
            ->findOrFail($booking_id);

        $existingReview = VendorReview::where('customer_id', Auth::id())
            ->where('vendor_id', $booking->vendor_id)
            ->where('service_id', $booking->service_id)
            ->exists();

        if ($existingReview) {
            return redirect()->route('customer.reviews.index')
                ->with('error', 'You have already reviewed this service.');
        }

        return view('customer.reviews.create', compact('booking'));
    }

    // Store customer review
    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        $booking = Booking::where('id', $validated['booking_id'])
            ->where('customer_id', Auth::id())
            ->where('status', 'completed')
            ->firstOrFail();

        $existingReview = VendorReview::where('customer_id', Auth::id())
            ->where('vendor_id', $booking->vendor_id)
            ->where('service_id', $booking->service_id)
            ->exists();

        if ($existingReview) {
            return redirect()->route('customer.reviews.index')
                ->with('error', 'You have already reviewed this service.');
        }

        VendorReview::create([
            'customer_id' => Auth::id(),
            'vendor_id' => $booking->vendor_id,
            'service_id' => $booking->service_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'status' => 'pending',
        ]);

        return redirect()->route('customer.reviews.index')
            ->with('success', 'Your review has been submitted successfully!');
    }
}
