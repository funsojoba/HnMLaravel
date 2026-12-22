<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramImage extends Model
{
    protected $fillable = ['program', 'image_url', 'sort_order'];

    public function scopeForProgram($query, string $program)
    {
        return $query->where('program', $program)->orderBy('sort_order')->orderBy('id');
    }
}
