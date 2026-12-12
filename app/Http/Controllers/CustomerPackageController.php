<?php

namespace App\Http\Controllers;


use App\Models\VendorPackage;

class CustomerPackageController extends Controller
{
    // Show packages of active vendors only
    public function index()
    {
        $packages = VendorPackage::with([
                'vendor.vendorProfile',
                'service'
            ])
            ->where('status', 'active')
            ->whereHas('vendor', function ($query) {
                $query->where('status', 'active');
            })
            ->latest()
            ->paginate(12);

        return view('customer.packages.index', compact('packages'));
    }
}
