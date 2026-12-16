
<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VendorProfileController;
use App\Http\Controllers\VendorServiceController;
use App\Http\Controllers\VendorPackageController;
use App\Http\Controllers\VendorBookingController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminVendorController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\AdminReviewController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\VendorGalleryController;
use App\Http\Controllers\VendorReviewController;
use App\Http\Controllers\VendorAvailabilityController;
use App\Http\Controllers\CustomerServiceController;
use App\Http\Controllers\CustomerPackageController;
use App\Http\Controllers\CustomerBookingController;
use App\Http\Controllers\CustomerReviewController;
use App\Http\Controllers\CustomerProfileController;

use App\Models\VendorService;




Route::get('/', function () {

    $services = VendorService::with('vendor')
        ->where('status', 'active')
        ->whereHas('vendor', function ($query) {
            $query->where('status', 'active');
        })
        ->latest()
        ->take(6)
        ->get();

    return view('welcome', compact('services'));

})->name('home');


// Role-based dashboard redirect
Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'vendor' => redirect()->route('vendor.dashboard'),
        'customer' => redirect()->route('customer.dashboard'),
        default => abort(403),
    };
})->middleware('auth')->name('dashboard');

// Admin Dashboard
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.updateRole');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::get('/vendors', [AdminVendorController::class, 'index'])->name('vendors.index');
    Route::patch('/vendors/{vendor}/status', [AdminVendorController::class, 'updateStatus'])->name('vendors.updateStatus');
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');  
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('/services', [AdminServiceController::class, 'index'])->name('services.index');
    Route::patch('/services/{service}/status', [AdminServiceController::class, 'updateStatus'])->name('services.updateStatus');
    Route::delete('/services/{service}', [AdminServiceController::class, 'destroy'])->name('services.destroy');
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/status', [AdminReviewController::class, 'updateStatus'])->name('reviews.updateStatus');
Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
});

// Vendor Dashboard
Route::middleware(['auth', 'role:vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/dashboard', function () {

    $user = auth()->user();

    // Vendor Profile
    $profile = $user->vendorProfile;

    // Total Services
    $totalServices = \App\Models\VendorService::where(
        'vendor_id', $user->id
    )->count();

    // Total Bookings
    $totalBookings = \App\Models\Booking::where(
        'vendor_id', $user->id
    )->count();

    // Pending Bookings
    $pendingBookings = \App\Models\Booking::where('vendor_id', $user->id)
        ->where('status', 'pending')
        ->count();

    // Completed Bookings
    $completedBookings = \App\Models\Booking::where('vendor_id', $user->id)
        ->where('status', 'completed')
        ->count();
          // Recent 5 Booking Requests
    $recentBookings = \App\Models\Booking::with('customer')
        ->where('vendor_id', $user->id)
        ->latest()
        ->take(5)
        ->get();
        // Recent Activities
$recentActivities = \App\Models\Booking::with(['customer', 'service'])
    ->where('vendor_id', $user->id)
    ->latest('updated_at')
    ->take(5)
    ->get();
    // Vendor Recent Services
$vendorServices = \App\Models\VendorService::where(
    'vendor_id', $user->id
)
    ->latest()
    ->take(5)
    ->get();

    return view('vendor.dashboard', compact(
    'profile',
    'totalServices',
    'totalBookings',
    'pendingBookings',
    'completedBookings',
    'recentBookings',
    'recentActivities',
    'vendorServices'
));

})->name('dashboard');
    Route::get('/profile', [VendorProfileController::class, 'edit'])
    ->name('profile.edit');

    Route::post('/profile', [VendorProfileController::class, 'update'])
    ->name('profile.update');

// Vendor Services Routes
Route::get('/services', [VendorServiceController::class, 'index'])
    ->name('services.index');

Route::get('/services/create', [VendorServiceController::class, 'create'])
    ->name('services.create');

Route::post('/services', [VendorServiceController::class, 'store'])
    ->name('services.store');

Route::get('/services/{id}/edit', [VendorServiceController::class, 'edit'])
    ->name('services.edit');

Route::put('/services/{id}', [VendorServiceController::class, 'update'])
    ->name('services.update');

Route::delete('/services/{id}', [VendorServiceController::class, 'destroy'])
    ->name('services.destroy');
    // Vendor Packages Routes
Route::get('/packages', [VendorPackageController::class, 'index'])
    ->name('packages.index');

Route::get('/packages/create', [VendorPackageController::class, 'create'])
    ->name('packages.create');

Route::post('/packages', [VendorPackageController::class, 'store'])
    ->name('packages.store');

Route::get('/packages/{id}/edit', [VendorPackageController::class, 'edit'])
    ->name('packages.edit');

Route::put('/packages/{id}', [VendorPackageController::class, 'update'])
    ->name('packages.update');
    // Change Vendor Password
Route::put('/profile/password', [VendorProfileController::class, 'updatePassword'])
    ->name('profile.password');

Route::delete('/packages/{id}', [VendorPackageController::class, 'destroy'])
    ->name('packages.destroy');
    // Vendor Booking Requests
Route::get('/bookings', [VendorBookingController::class, 'index'])
    ->name('bookings.index');

Route::post('/bookings/{id}/accept', [VendorBookingController::class, 'accept'])
    ->name('bookings.accept');

Route::post('/bookings/{id}/reject', [VendorBookingController::class, 'reject'])
    ->name('bookings.reject');
    Route::post('/bookings/{id}/complete', [VendorBookingController::class, 'complete'])
    ->name('bookings.complete');
    // Vendor Gallery Routes
Route::get('/gallery', [VendorGalleryController::class, 'index'])
    ->name('gallery.index');

Route::post('/gallery', [VendorGalleryController::class, 'store'])
    ->name('gallery.store');

Route::delete('/gallery/{id}', [VendorGalleryController::class, 'destroy'])
    ->name('gallery.destroy');
    // Vendor Reviews
Route::get('/reviews', [VendorReviewController::class, 'index'])
    ->name('reviews.index');
    // Vendor Availability
Route::get('/availability', [VendorAvailabilityController::class, 'index'])
    ->name('availability.index');

Route::post('/availability', [VendorAvailabilityController::class, 'store'])
    ->name('availability.store');

});

// Customer Dashboard
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', function () {

    $user = auth()->user();

    // Total Bookings
    $totalBookings = \App\Models\Booking::where(
        'customer_id', $user->id
    )->count();

    // Pending Bookings
    $pendingBookings = \App\Models\Booking::where('customer_id', $user->id)
        ->where('status', 'pending')
        ->count();

    // Accepted Bookings
    $acceptedBookings = \App\Models\Booking::where('customer_id', $user->id)
        ->where('status', 'accepted')
        ->count();

    // Completed Bookings
    $completedBookings = \App\Models\Booking::where('customer_id', $user->id)
        ->where('status', 'completed')
        ->count();
        // Recent 5 Customer Bookings
$recentBookings = \App\Models\Booking::with([
    'vendor.vendorProfile',
    'service'
])
    ->where('customer_id', $user->id)
    ->latest()
    ->take(5)
    ->get();
    // Customer Recent Activities
$recentActivities = \App\Models\Booking::with([
    'vendor.vendorProfile',
    'service'
])
    ->where('customer_id', $user->id)
    ->latest('updated_at')
    ->take(5)
    ->get();

    return view('customer.dashboard', compact(
        'totalBookings',
        'pendingBookings',
        'acceptedBookings',
        'completedBookings',
        'recentBookings',
        'recentActivities'
    ));

})->name('dashboard');
    // Browse Services
Route::get('/services', [CustomerServiceController::class, 'index'])
    ->name('services.index');
    // View Packages
Route::get('/packages', [CustomerPackageController::class, 'index'])
    ->name('packages.index');
    // Customer Booking Routes
Route::get('/bookings/create/{service_id}', [CustomerBookingController::class, 'create'])
    ->name('bookings.create');

Route::post('/bookings', [CustomerBookingController::class, 'store'])
    ->name('bookings.store');
    Route::get('/my-bookings', [CustomerBookingController::class, 'index'])
    ->name('bookings.index');
    // Customer Cancel Booking
Route::patch('/bookings/{id}/cancel', [CustomerBookingController::class, 'cancel'])
    ->name('bookings.cancel');
    // Customer Reviews
Route::get('/reviews', [CustomerReviewController::class, 'index'])
    ->name('reviews.index');

Route::get('/reviews/create/{booking_id}', [CustomerReviewController::class, 'create'])
    ->name('reviews.create');

Route::post('/reviews', [CustomerReviewController::class, 'store'])
    ->name('reviews.store');
    // Customer Profile
Route::get('/profile', [CustomerProfileController::class, 'edit'])
    ->name('profile.edit');

Route::put('/profile', [CustomerProfileController::class, 'update'])
    ->name('profile.update');
    // Change Customer Password
Route::put('/profile/password', [CustomerProfileController::class, 'updatePassword'])
    ->name('profile.password');
});

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
