<?php

namespace App\Http\Controllers;

use App\Models\VendorService;
use App\Models\User;
use Illuminate\Http\Request;

class AdminServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = VendorService::when($request->search, function ($query, $search) {
                $query->where('service_name', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $vendorNames = User::pluck('name', 'id');

        return view('admin.services.index', compact('services', 'vendorNames'));
    }
    public function updateStatus(Request $request, VendorService $service)
{
    $request->validate([
        'status' => 'required|in:active,inactive',
    ]);

    $service->status = $request->status;
    $service->save();

    return back()->with('success', 'Status updated for ' . $service->service_name);
}

public function destroy(VendorService $service)
{
    $service->delete();

    return back()->with('success', 'Service deleted.');
}
}