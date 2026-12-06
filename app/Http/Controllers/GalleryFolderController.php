<?php

namespace App\Http\Controllers;

use App\Models\GalleryFolder;
use Illuminate\Http\Request;

class GalleryFolderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image_url'] = \App\Support\MediaStorage::storeAndGetUrl($request->file('cover_image'), 'gallery_folders');
        }

        GalleryFolder::create($validated);

        return back()->with('success', 'Folder created.');
    }

    public function show(GalleryFolder $galleryFolder)
    {
        $items = $galleryFolder->items()->orderBy('sort_order')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.pages.gallery-folder', compact('galleryFolder', 'items'));
    }

    public function update(Request $request, GalleryFolder $galleryFolder)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            \App\Support\MediaStorage::delete($galleryFolder->cover_image_url);
            $validated['cover_image_url'] = \App\Support\MediaStorage::storeAndGetUrl($request->file('cover_image'), 'gallery_folders');
        }

        $galleryFolder->update($validated);

        return back()->with('success', 'Folder updated.');
    }

    public function destroy(GalleryFolder $galleryFolder)
    {
        foreach ($galleryFolder->items as $item) {
            \App\Support\MediaStorage::delete($item->image_url);
        }
        \App\Support\MediaStorage::delete($galleryFolder->cover_image_url);
        $galleryFolder->items()->delete(); // Delete all items inside
        $galleryFolder->delete();
        return redirect()->route('admin.gallery')->with('success', 'Folder and its contents deleted.');
    }

    public function publicShow(GalleryFolder $galleryFolder)
    {
        if (!$galleryFolder->is_active) {
            abort(404);
        }
        $items = $galleryFolder->items()->where('is_active', true)->orderBy('sort_order')->orderBy('created_at', 'desc')->get();
        return view('gallery-show', compact('galleryFolder', 'items'));
    }
}
