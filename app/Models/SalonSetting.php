<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonSetting extends Model
{
    protected $fillable = [
        'salon_name',
        'tagline',
        'address',
        'phone',
        'email',
        'logo',
        'receipt_footer',
    ];
}
