<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Models\VendorService;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::when($request->search, function ($query, $search) {
                $query->where('event_name', 'like', "%{$search}%")
                      ->orWhere('event_type', 'like', "%{$search}%");
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $userNames = User::pluck('name', 'id');
        $serviceNames = VendorService::pluck('service_name', 'id');

        return view('admin.bookings.index', compact('bookings', 'userNames', 'serviceNames'));
    }
        public function destroy(Booking $booking)
    {
        $booking->delete();

        return back()->with('success', 'Booking deleted.');
    }
}