<?php

namespace App\Http\Controllers;


use App\Models\VendorService;

class CustomerServiceController extends Controller
{
    // Show all active vendor services
    public function index()
    {
        $services = VendorService::with(['vendor.vendorProfile'])
            ->where('status', 'active')
            ->latest()
            ->paginate(12);

        return view('customer.services.index', compact('services'));
    }
}
