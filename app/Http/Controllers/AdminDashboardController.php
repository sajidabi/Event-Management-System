<?php

namespace App\Http\Controllers;


use App\Models\Booking;
use App\Models\User;
use App\Models\VendorService;
use App\Models\VendorReview;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();

        $totalVendors = User::where('role', 'vendor')->count();

        $activeVendors = User::where('role', 'vendor')
            ->where('status', 'active')
            ->count();

        $inactiveVendors = User::where('role', 'vendor')
            ->where('status', 'inactive')
            ->count();

        $totalServices = VendorService::count();

        $totalBookings = Booking::count();

$pendingBookings = Booking::where('status', 'pending')->count();

$acceptedBookings = Booking::where('status', 'accepted')->count();

$rejectedBookings = Booking::where('status', 'rejected')->count();

$completedBookings = Booking::where('status', 'completed')->count();


        // Latest 5 bookings
        $recentBookings = Booking::latest()
            ->take(5)
            ->get();
            // Latest 5 customer reviews
$recentReviews = VendorReview::with([
    'customer',
    'vendor',
    'service'
])
    ->latest()
    ->take(5)
    ->get();
    // Review Status Counts
$pendingReviews = VendorReview::where('status', 'pending')->count();

$approvedReviews = VendorReview::where('status', 'approved')->count();

        // Customer and vendor names
        $userNames = User::pluck('name', 'id');

        // Service names
        $serviceNames = VendorService::pluck('service_name', 'id');

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalVendors',
            'activeVendors',
            'inactiveVendors',
            'totalServices',
            'totalBookings',
            'recentBookings',
            'userNames',
            'serviceNames',
            'pendingBookings',
            'acceptedBookings',
            'rejectedBookings',
            'completedBookings',
            'recentReviews',
            'pendingReviews',
             'approvedReviews'

        ));
    }
}
