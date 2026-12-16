<?php


namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\User;
use App\Models\VendorService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = Review::when($request->search, function ($query, $search) {
                $query->where('comment', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $userNames = User::pluck('name', 'id');
        $serviceNames = VendorService::pluck('service_name', 'id');

        return view('admin.reviews.index', compact('reviews', 'userNames', 'serviceNames'));
    }

    public function updateStatus(Request $request, Review $review)
    {
        $request->validate([
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
        ]);

        $review->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Review status updated successfully.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Review deleted.');
    }
}
