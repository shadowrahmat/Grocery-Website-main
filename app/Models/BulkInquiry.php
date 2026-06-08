<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BulkInquiry extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'company', 'inquiry_type',
        'products_needed', 'estimated_quantity', 'delivery_location',
        'message', 'status',
    ];
}
