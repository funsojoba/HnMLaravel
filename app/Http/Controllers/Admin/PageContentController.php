<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageContent;
use App\Services\CloudinaryUploader;
use Illuminate\Http\Request;

class PageContentController extends Controller
{
    public function __construct(private CloudinaryUploader $cloudinary)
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
        ]);

        $old = PageContent::valueFor($data['key']);

        $url = $this->cloudinary->upload($request->file('image'), 'page-content');

        PageContent::store($data['key'], $data['page'], 'image', $url);

        if ($old) {
            rescue(fn () => $this->cloudinary->deleteByUrl($old), report: false);
        }

        return response()->json(['url' => $url]);
    }
}
