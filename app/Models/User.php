<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
    'name',
    'email',
    'role',
    'password',
    'phone',
    'address',
    'profile_image',
    'status',
];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

public function vendorProfile()
{
    
    return $this->hasOne(VendorProfile::class);
}


public function vendorServices()
{
    return $this->hasMany(VendorService::class, 'vendor_id');
}
public function vendorPackages()
{
    return $this->hasMany(VendorPackage::class, 'vendor_id');
}
// Customer ki bookings
public function customerBookings(): HasMany
{
    return $this->hasMany(Booking::class, 'customer_id');
}

// Vendor ki booking requests
public function vendorBookings(): HasMany
{
    return $this->hasMany(Booking::class, 'vendor_id');
}

// Vendor Gallery Images
public function vendorGalleries()
{
    return $this->hasMany(VendorGallery::class, 'vendor_id');
}
// Customer ke diye hue reviews
public function customerReviews()
{
    return $this->hasMany(VendorReview::class, 'customer_id');
}

// Vendor ko milne wale reviews
public function vendorReviews()
{
    return $this->hasMany(VendorReview::class, 'vendor_id');
}
// Vendor availability relationship
public function vendorAvailabilities()
{
    return $this->hasMany(VendorAvailability::class, 'vendor_id');
}
}
