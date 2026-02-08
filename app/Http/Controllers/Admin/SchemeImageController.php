<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchemeImage;
use App\Models\Scheme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class SchemeImageController extends Controller
{
    /**
     * Display all scheme images with scheme info
     */
    public function index()
    {
        $schemeImages = SchemeImage::with(['user', 'scheme'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('admin.scheme-images.index', compact('schemeImages'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $schemes = Scheme::active()->get();
        return view('admin.scheme-images.create', compact('schemes'));
    }

    /**
     * Store OR Update scheme image (ONE IMAGE PER SCHEME)
     */
    public function store(Request $request)
    {
        $request->validate([
            'scheme_id' => 'required|exists:schemes,id',
            'scheme_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'scheme_title' => 'nullable|string|max:255'
        ]);

        $userId = Auth::id();

        // CHECK IF IMAGE ALREADY EXISTS FOR THIS SCHEME
        $schemeImage = SchemeImage::where('scheme_id', $request->scheme_id)
            ->where('user_id', $userId)
            ->first();

        $image = $request->file('scheme_image');
        $filename = 'scheme_' . $request->scheme_id . '_' . time() . '.' . $image->getClientOriginalExtension();

        $uploadPath = public_path('uploads/scheme-images');
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0777, true);
        }

        $image->move($uploadPath, $filename);

        if ($schemeImage) {
            // DELETE OLD IMAGE
            $oldImagePath = public_path($schemeImage->scheme_image_path);
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }

            // UPDATE EXISTING RECORD
            $schemeImage->update([
                'scheme_image_path' => 'uploads/scheme-images/' . $filename,
                'scheme_title' => $request->scheme_title
            ]);

            return redirect()->route('scheme-images.index')
                ->with('success', 'Scheme image updated successfully!');
        }

        // CREATE NEW RECORD IF NOT EXISTS
        SchemeImage::create([
            'user_id' => $userId,
            'scheme_id' => $request->scheme_id,
            'scheme_image_path' => 'uploads/scheme-images/' . $filename,
            'scheme_title' => $request->scheme_title
        ]);

        return redirect()->route('scheme-images.index')
            ->with('success', 'Scheme image uploaded successfully!');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $schemeImage = SchemeImage::where('scheme_image_id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $schemes = Scheme::active()->get();

        return view('admin.scheme-images.edit', compact('schemeImage', 'schemes'));
    }

    /**
     * Update scheme image
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'scheme_id' => 'required|exists:schemes,id',
            'scheme_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'scheme_title' => 'nullable|string|max:255'
        ]);

        $schemeImage = SchemeImage::where('scheme_image_id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($request->hasFile('scheme_image')) {
            $oldImagePath = public_path($schemeImage->scheme_image_path);
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }

            $image = $request->file('scheme_image');
            $filename = 'scheme_' . $request->scheme_id . '_' . time() . '.' . $image->getClientOriginalExtension();

            $uploadPath = public_path('uploads/scheme-images');
            $image->move($uploadPath, $filename);

            $schemeImage->scheme_image_path = 'uploads/scheme-images/' . $filename;
        }

        $schemeImage->scheme_id = $request->scheme_id;
        $schemeImage->scheme_title = $request->scheme_title;
        $schemeImage->save();

        return redirect()->route('scheme-images.index')
            ->with('success', 'Scheme image updated successfully!');
    }

    /**
     * Delete scheme image
     */
    public function destroy($id)
    {
        $schemeImage = SchemeImage::where('scheme_image_id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $imagePath = public_path($schemeImage->scheme_image_path);
        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }

        $schemeImage->delete();

        return redirect()->route('scheme-images.index')
            ->with('success', 'Scheme image deleted successfully!');
    }

    /**
     * Get scheme image (SINGLE IMAGE)
     */
    public function getSchemeImages($schemeId)
    {
        $scheme = Scheme::findOrFail($schemeId);

        $image = SchemeImage::where('scheme_id', $schemeId)->first();

        return view('admin.scheme-images.scheme-gallery', compact('image', 'scheme'));
    }
}
