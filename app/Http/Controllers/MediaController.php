<?php

namespace App\Http\Controllers;

use App\Models\Media;

class MediaController extends Controller
{
    public function show(Media $media)
    {
        return response($media->binary(), 200, [
            'Content-Type' => $media->mime_type,
            'Content-Length' => (string) $media->size,
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
