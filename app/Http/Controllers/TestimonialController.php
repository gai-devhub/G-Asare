<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::ordered()->get();
        return view('admin.pages.testimonials', compact('testimonials'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'quote' => 'required|string',
            'author_name' => 'required|string|max:255',
            'author_role' => 'nullable|string|max:255',
            'author_image_url' => 'nullable|image|max:10240',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('author_image_url')) {
            $data['author_image_url'] = \App\Support\MediaStorage::storeAndGetUrl($request->file('author_image_url'), 'testimonials');
        }

        Testimonial::create($data);

        return back()->with('success', 'Testimonial added.');
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $data = $request->validate([
            'quote' => 'required|string',
            'author_name' => 'required|string|max:255',
            'author_role' => 'nullable|string|max:255',
            'author_image_url' => 'nullable|image|max:10240',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('author_image_url')) {
            \App\Support\MediaStorage::delete($testimonial->author_image_url);
            $data['author_image_url'] = \App\Support\MediaStorage::storeAndGetUrl($request->file('author_image_url'), 'testimonials');
        } else {
            unset($data['author_image_url']);
        }

        $testimonial->update($data);

        return back()->with('success', 'Testimonial updated.');
    }

    public function destroy(Testimonial $testimonial)
    {
        \App\Support\MediaStorage::delete($testimonial->author_image_url);
        $testimonial->delete();
        return back()->with('success', 'Testimonial deleted.');
    }
}
