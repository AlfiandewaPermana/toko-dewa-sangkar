<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'shop_name',
        'tagline',
        'description',
        'vision',
        'mission',
        'address',
        'phone',
        'whatsapp',
        'email',
        'logo',
        'hero_image',
        'instagram',
        'facebook',
    ];
}