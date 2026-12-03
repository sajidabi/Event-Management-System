<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VendorGalleryController extends Controller
{
    // Show vendor gallery
    public function index()
    {
        $images = Auth::user()
            ->vendorGalleries()
            ->latest()
            ->paginate(12);

        return view('vendor.gallery.index', compact('images'));
    }

    // Upload gallery image
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'caption' => 'nullable|string|max:255',
        ]);

        $imagePath = $request->file('image')
            ->store('vendor-gallery', 'public');

        Auth::user()->vendorGalleries()->create([
            'image_path' => $imagePath,
            'caption' => $request->caption,
        ]);

        return redirect()
            ->route('vendor.gallery.index')
            ->with('success', 'Gallery image uploaded successfully!');
    }

    // Delete gallery image
    public function destroy($id)
    {
        $image = Auth::user()
            ->vendorGalleries()
            ->findOrFail($id);

        Storage::disk('public')->delete($image->image_path);

        $image->delete();

        return redirect()
            ->route('vendor.gallery.index')
            ->with('success', 'Gallery image deleted successfully!');
    }
}
