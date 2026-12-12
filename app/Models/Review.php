<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'vendor_reviews';

    protected $fillable = [
        'customer_id',
        'vendor_id',
        'service_id',
        'rating',
        'comment',
        'status'
    ];
}
