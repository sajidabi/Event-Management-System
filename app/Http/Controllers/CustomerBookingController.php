<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\VendorService;
use App\Models\VendorPackage;
use App\Models\VendorAvailability;
use App\Models\Booking;
use Carbon\Carbon;

class CustomerBookingController extends Controller
{
    // Show customer bookings
    public function index()
    {
        $bookings = Booking::with(['vendor.vendorProfile', 'service', 'package'])
            ->where('customer_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('customer.bookings.index', compact('bookings'));
    }

    // Cancel customer booking
    public function cancel($id)
    {
        // Find only the logged-in customer's booking
        $booking = Booking::where('customer_id', Auth::id())
            ->findOrFail($id);

        // Only Pending and Accepted bookings can be cancelled
        if (!in_array($booking->status, ['pending', 'accepted'])) {
            return redirect()
                ->route('customer.bookings.index')
                ->with('error', 'Only pending or accepted bookings can be cancelled.');
        }

        // Update booking status
        $booking->update([
            'status' => 'cancelled'
        ]);

        return redirect()
            ->route('customer.bookings.index')
            ->with('success', 'Booking cancelled successfully!');
    }

    // Show booking form
    public function create($service_id)
    {
        $service = VendorService::with('vendor.vendorProfile')
            ->where('status', 'active')
            ->whereHas('vendor', function ($query) {
                $query->where('status', 'active');
            })
            ->findOrFail($service_id);

        $packages = VendorPackage::where('service_id', $service->id)
            ->where('vendor_id', $service->vendor_id)
            ->where('status', 'active')
            ->get();

        // Get vendor weekly availability
        $availabilities = VendorAvailability::where('vendor_id', $service->vendor_id)
            ->get()
            ->keyBy('day_of_week');

        return view('customer.bookings.create', compact(
            'service',
            'packages',
            'availabilities'
        ));
    }

    // Store booking
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:vendor_services,id',
            'package_id' => 'nullable|exists:vendor_packages,id',
            'event_name' => 'required|string|max:150',
            'event_type' => 'required|string|max:100',
            'event_date' => 'required|date|after_or_equal:today',
            'event_time' => 'nullable|date_format:H:i',
            'event_location' => 'required|string|max:255',
            'guest_count' => 'nullable|integer|min:1',
            'message' => 'nullable|string',
        ]);

        $service = VendorService::where('status', 'active')
            ->whereHas('vendor', function ($query) {
                $query->where('status', 'active');
            })
            ->findOrFail($validated['service_id']);

        // Check selected package
        if (!empty($validated['package_id'])) {
            $packageExists = VendorPackage::where('id', $validated['package_id'])
                ->where('service_id', $service->id)
                ->where('vendor_id', $service->vendor_id)
                ->where('status', 'active')
                ->exists();

            if (!$packageExists) {
                return back()->withErrors([
                    'package_id' => 'Please select a valid package.'
                ])->withInput();
            }
        }

        // Check vendor availability for selected day
        $dayName = Carbon::parse($validated['event_date'])->format('l');

        $availability = VendorAvailability::where('vendor_id', $service->vendor_id)
            ->where('day_of_week', $dayName)
            ->first();

        if (!$availability || !$availability->is_available) {
            return back()->withErrors([
                'event_date' => 'The vendor is not available on this day. Please select another date.'
            ])->withInput();
        }

        // Check selected event time against vendor working hours
        if (!empty($validated['event_time'])) {

            $eventTime = $validated['event_time'];
            $startTime = Carbon::parse($availability->start_time)->format('H:i');
            $endTime = Carbon::parse($availability->end_time)->format('H:i');

            if ($eventTime < $startTime || $eventTime >= $endTime) {
                return back()->withErrors([
                    'event_time' => 'Please select a time within the vendor working hours: '
                        . $startTime . ' to ' . $endTime
                ])->withInput();
            }
        }

        // Save booking
        Booking::create([
            'customer_id' => Auth::id(),
            'vendor_id' => $service->vendor_id,
            'service_id' => $service->id,
            'package_id' => $validated['package_id'] ?? null,
            'event_name' => $validated['event_name'],
            'event_type' => $validated['event_type'],
            'event_date' => $validated['event_date'],
            'event_time' => $validated['event_time'] ?? null,
            'event_location' => $validated['event_location'],
            'guest_count' => $validated['guest_count'] ?? null,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('customer.bookings.index')
            ->with('success', 'Your booking request has been submitted successfully!');
    }
}
