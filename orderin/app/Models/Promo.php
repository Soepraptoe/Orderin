<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $fillable = [
        'slot',
        'gambar',
        'gambar_mobile',
    ];
}
