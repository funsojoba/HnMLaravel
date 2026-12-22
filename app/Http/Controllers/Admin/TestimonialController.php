<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['sort_order'] = Testimonial::where('page', $data['page'])->max('sort_order') + 1;

        $testimonial = Testimonial::create($data);

        return response()->json(['testimonial' => $testimonial]);
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $testimonial->update($this->validated($request));

        return response()->json(['testimonial' => $testimonial]);
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return response()->json(['ok' => true]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'page' => 'required|string|max:255',
            'quote' => 'required|string|max:1000',
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);
    }
}
