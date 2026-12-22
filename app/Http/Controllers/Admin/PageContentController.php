<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageContent;
use App\Services\MediaUploader;
use Illuminate\Http\Request;
use RuntimeException;

class PageContentController extends Controller
{
    public function __construct(private MediaUploader $media)
    {
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string|max:255',
            'page' => 'required|string|max:255',
            'type' => 'required|in:text,richtext,link',
            'value' => 'nullable|string',
        ]);

        PageContent::store($data['key'], $data['page'], $data['type'], $data['value'] ?? '');

        return response()->json(['ok' => true]);
    }

    public function uploadImage(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string|max:255',
            'page' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'image.mimes' => 'Only JPG, PNG and WEBP images are supported.',
            'image.max' => 'Image must be smaller than 5MB.',
            'image.uploaded' => 'Image must be smaller than 5MB.',
        ]);

        $old = PageContent::valueFor($data['key']);

        try {
            $media = $this->media->store($request->file('image'));
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $url = $this->media->urlFor($media);

        PageContent::store($data['key'], $data['page'], 'image', $url);

        if ($old) {
            rescue(fn () => $this->media->deleteByUrl($old), report: false);
        }

        return response()->json(['url' => $url]);
    }
}
