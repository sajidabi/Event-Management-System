<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorAvailabilityController extends Controller
{
    // Show vendor availability
    public function index()
    {
        $availabilities = Auth::user()
            ->vendorAvailabilities()
            ->orderByRaw("FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')")
            ->get();

        return view('vendor.availability.index', compact('availabilities'));
    }

    // Save vendor availability
    public function store(Request $request)
    {
        $validated = $request->validate([
            'availability' => 'required|array',
            'availability.*.is_available' => 'nullable|boolean',
            'availability.*.start_time' => 'nullable|date_format:H:i',
            'availability.*.end_time' => 'nullable|date_format:H:i',
        ]);

        $days = [
            'Monday', 'Tuesday', 'Wednesday',
            'Thursday', 'Friday', 'Saturday', 'Sunday'
        ];

        foreach ($days as $day) {
            $data = $validated['availability'][$day] ?? [];

            $isAvailable = isset($data['is_available']);

            if ($isAvailable && (
                empty($data['start_time']) ||
                empty($data['end_time']) ||
                $data['start_time'] >= $data['end_time']
            )) {
                return back()
                    ->withErrors([
                        'availability' => "$day: Please enter valid start and end times."
                    ])
                    ->withInput();
            }

            Auth::user()->vendorAvailabilities()->updateOrCreate(
                ['day_of_week' => $day],
                [
                    'is_available' => $isAvailable,
                    'start_time' => $isAvailable ? $data['start_time'] : null,
                    'end_time' => $isAvailable ? $data['end_time'] : null,
                ]
            );
        }

        return redirect()
            ->route('vendor.availability.index')
            ->with('success', 'Availability updated successfully!');
    }
}
