<?php

namespace App\Http\Controllers;


use App\Models\VendorPackage;

class CustomerPackageController extends Controller
{
    // Show all active vendor packages
    public function index()
    {
        $packages = VendorPackage::with([
                'vendor.vendorProfile',
                'service'
            ])
            ->where('status', 'active')
            ->latest()
            ->paginate(12);

        return view('customer.packages.index', compact('packages'));
    }
}
