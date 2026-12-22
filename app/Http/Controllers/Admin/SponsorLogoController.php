<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SponsorLogo;
use App\Services\MediaUploader;
use Illuminate\Http\Request;
use RuntimeException;

class SponsorLogoController extends Controller
{
    public function __construct(private MediaUploader $media)
    {
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'image.mimes' => 'Only JPG, PNG and WEBP images are supported.',
            'image.max' => 'Image must be smaller than 5MB.',
            'image.uploaded' => 'Image must be smaller than 5MB.',
        ]);

        try {
            $media = $this->media->store($request->file('image'));
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $logo = SponsorLogo::create([
            'name' => $data['name'],
            'image_url' => $this->media->urlFor($media),
            'sort_order' => SponsorLogo::max('sort_order') + 1,
        ]);

        return response()->json(['sponsor' => $logo]);
    }

    public function destroy(SponsorLogo $sponsorLogo)
    {
        $sponsorLogo->delete();

        rescue(fn () => $this->media->deleteByUrl($sponsorLogo->image_url), report: false);

        return response()->json(['ok' => true]);
    }
}
