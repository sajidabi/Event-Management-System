<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\VendorReview;
use App\Models\User;
use App\Models\VendorService;

class AdminReportController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalVendors = User::where('role', 'vendor')->count();
        $totalCustomers = User::where('role', 'customer')->count();

        $totalServices = VendorService::count();
        $activeServices = VendorService::where('status', 'active')->count();
        $inactiveServices = VendorService::where('status', 'inactive')->count();

        $totalCategories = Category::count();

        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $acceptedBookings = Booking::where('status', 'accepted')->count();
        $rejectedBookings = Booking::where('status', 'rejected')->count();
        $completedBookings = Booking::where('status', 'completed')->count();
        $cancelledBookings = Booking::where('status', 'cancelled')->count();

        $totalReviews = VendorReview::count();
        $averageRating = VendorReview::avg('rating');

        return view('admin.reports.index', compact(
            'totalUsers', 'totalAdmins', 'totalVendors', 'totalCustomers',
            'totalServices', 'activeServices', 'inactiveServices',
            'totalCategories',
            'totalBookings', 'pendingBookings', 'acceptedBookings',
            'rejectedBookings', 'completedBookings', 'cancelledBookings',
            'totalReviews', 'averageRating'
        ));
    }
}