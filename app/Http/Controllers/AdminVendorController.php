<?php

namespace App\Http\Controllers;


use App\Models\User;
use App\Models\VendorService;
use Illuminate\Http\Request;

class AdminVendorController extends Controller
{
    public function index(Request $request)
    {
        $vendors = User::where('role', 'vendor')
            ->with('vendorProfile')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhereHas('vendorProfile', function ($q2) use ($search) {
                          $q2->where('business_name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $serviceCounts = VendorService::whereIn(
            'vendor_id',
            $vendors->getCollection()->pluck('id')
        )
            ->selectRaw('vendor_id, COUNT(*) as total')
            ->groupBy('vendor_id')
            ->pluck('total', 'vendor_id');

        return view('admin.vendors.index', compact('vendors', 'serviceCounts'));
    }

    public function updateStatus(Request $request, User $vendor)
    {
        if ($vendor->role !== 'vendor') {
            abort(404);
        }

        $request->validate([
            'status' => 'required|in:active,inactive'
        ]);

        $vendor->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Vendor status updated successfully.');
    }
}
