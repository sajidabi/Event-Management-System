<?php

namespace App\Http\Controllers;


use App\Models\VendorService;

class CustomerServiceController extends Controller
{
    // Show services of active vendors only
    public function index()
    {
        $services = VendorService::with(['vendor.vendorProfile'])
            ->where('status', 'active')
            ->whereHas('vendor', function ($query) {
                $query->where('status', 'active');
            })
            ->latest()
            ->paginate(12);

        return view('customer.services.index', compact('services'));
    }
}
