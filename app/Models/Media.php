<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = ['filename', 'mime_type', 'size', 'width', 'height', 'data'];

    protected $hidden = ['data'];

    public function binary(): string
    {
        return base64_decode($this->data);
    }
}
