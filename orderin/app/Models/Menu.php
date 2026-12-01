<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? asset('uploads/menu/' . $this->gambar) : null;
    }
}
