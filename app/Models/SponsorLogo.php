<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SponsorLogo extends Model
{
    protected $fillable = ['name', 'image_url', 'sort_order'];

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
