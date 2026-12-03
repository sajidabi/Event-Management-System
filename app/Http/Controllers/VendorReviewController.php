<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorReviewController extends Controller
{
    // Show vendor reviews
    public function index()
    {
        $reviews = Auth::user()
            ->vendorReviews()
            ->with(['customer', 'service'])
            ->latest()
            ->paginate(10);

        return view('vendor.reviews.index', compact('reviews'));
    }
}
