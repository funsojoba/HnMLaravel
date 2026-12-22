<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['page', 'quote', 'name', 'role', 'rating', 'sort_order'];

    public function scopeForPage($query, string $page)
    {
        return $query->where('page', $page)->orderBy('sort_order')->orderBy('id');
    }
}
