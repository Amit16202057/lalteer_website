<?php

namespace App\Http\Controllers\Admin;

use Str;
use Toastr;
use Illuminate\Http\Request;
use App\Models\GallerySection;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class GallerySectionController extends Controller
{
    public function __construct()
    {
        // Module Data
        $this->title = trans_choice('dashboard.blog', 1);
        $this->route = 'admin.gallery_section';
        $this->view = 'admin.gallery_section';
        $this->path = 'gallery_section';
    }

    public function index()
    {
        //
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;
        $data['path'] = $this->path;

        $data['rows'] = GallerySection::orderBy('id', 'desc')->get();

        return view($this->view . '.index', $data);
    }

    public function create()
    {
        //
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;

        // $data['newsletter_direct_videos'] = NewsletterDirectVideo::where('status', '1')->get();

        return view($this->view . '.create', $data);
    }

    public function store(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validation for the main image
            'multiple_images' => 'nullable|array',
            'multiple_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048', // Validation for multiple images
            'multiple_videos' => 'nullable|array',
            'multiple_videos.*' => 'mimes:mp4,mkv,avi,webm|max:50000', // Validation for multiple videos
        ]);

        // Handle the main image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = public_path('uploads/gallery_section_images');
            $image->move($imagePath, $imageName);
        } else {
            $imageName = 'default.jpg'; // Default image if not provided
        }

        // Handle multiple images upload
        $multipleImages = [];
        if ($request->hasFile('multiple_images')) {
            foreach ($request->file('multiple_images') as $image) {
                $imageName = time() . '_' . $image->getClientOriginalName();
                $imagePath = public_path('uploads/gallery_section_images');
                $image->move($imagePath, $imageName);
                $multipleImages[] = 'uploads/gallery_section_images/' . $imageName;
            }
        }

        // Handle multiple videos upload
        $multipleVideos = [];
        if ($request->hasFile('multiple_videos')) {
            foreach ($request->file('multiple_videos') as $video) {
                $videoName = time() . '_' . $video->getClientOriginalName();
                $videoPath = public_path('uploads/gallery_section_videos');
                $video->move($videoPath, $videoName);
                $multipleVideos[] = 'uploads/gallery_section_videos/' . $videoName;
            }
        }

        // Create a new gallery section record
        $gallerySection = new GallerySection();
        $gallerySection->title = $request->input('title');
        $gallerySection->image = 'uploads/gallery_section_images/' . $imageName;
        $gallerySection->multiple_images = json_encode($multipleImages);
        $gallerySection->multiple_videos = json_encode($multipleVideos);
        $gallerySection->status = 1; // You can set this dynamically if needed
        $gallerySection->save();

        // Show success message
        Toastr::success(__('dashboard.created_successfully'), __('dashboard.success'));

        return redirect()->route($this->route . '.index');
    }

    public function show(GallerySection $article, $id)
    {
        //
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;
        $data['path'] = $this->path;
        // dd($article->first());
        if ($id) {
            $data['row'] = $article->find($id);
        }

        return view($this->view . '.show', $data);
    }

public function edit(GallerySection $gallerySection)
{
    $data['title'] = $this->title;
    $data['route'] = $this->route;
    $data['view'] = $this->view;
    $data['path'] = $this->path;

    $data['row'] = $gallerySection;
    $data['newsletter_photos'] = GallerySection::where('status', '1')->get();

    return view($this->view . '.edit', $data);
}


    public function update(Request $request, $id)
{
    // Validate the incoming request
    $request->validate([
        'title' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Main image
        'multiple_images' => 'nullable|array',
        'multiple_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        'multiple_videos' => 'nullable|array',
        'multiple_videos.*' => 'mimes:mp4,mkv,avi,webm|max:50000',
        'existing_images' => 'nullable|array', // IDs or paths of images to keep
    ]);

    // Find the gallery section
    $gallerySection = GallerySection::findOrFail($id);

    // Update title and status
    $gallerySection->title = $request->input('title');
    $gallerySection->status = $request->input('status', 1);

    // Update main image if uploaded
    if ($request->hasFile('image')) {
        if (is_file(public_path($gallerySection->image))) {
            unlink(public_path($gallerySection->image));
        }
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads/gallery_section_images'), $imageName);
        $gallerySection->image = 'uploads/gallery_section_images/' . $imageName;
    }

    // Handle multiple images (delete removed and add new ones)
    $existingImages = json_decode($request->input('existing_multiple_images', '[]'), true);
    $currentImages = json_decode($gallerySection->multiple_images, true) ?? [];

    // Delete removed images from disk
    foreach ($currentImages as $imagePath) {
        if (!in_array($imagePath, $existingImages)) {
            if (is_file(public_path($imagePath))) {
                unlink(public_path($imagePath));
            }
        }
    }

    // Keep only existing images
    $updatedImages = $existingImages;

    // Upload new images
    if ($request->hasFile('multiple_images')) {
        foreach ($request->file('multiple_images') as $image) {
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/gallery_section_images'), $imageName);
            $updatedImages[] = 'uploads/gallery_section_images/' . $imageName;
        }
    }

    $gallerySection->multiple_images = json_encode($updatedImages);

    // Handle multiple videos
    $existingVideos = json_decode($gallerySection->multiple_videos, true) ?? [];
    if ($request->hasFile('multiple_videos')) {
        foreach ($request->file('multiple_videos') as $video) {
            $videoName = time() . '_' . $video->getClientOriginalName();
            $video->move(public_path('uploads/gallery_section_videos'), $videoName);
            $existingVideos[] = 'uploads/gallery_section_videos/' . $videoName;
        }
        $gallerySection->multiple_videos = json_encode($existingVideos);
    }

    $gallerySection->save();

    // Handle translations
    if ($request->has('title_bn')) {
        storeTranslation('gallery_sections', 'title', $gallerySection->id, 'bn', $request->title_bn);
    }
    if ($request->has('title')) {
        storeTranslation('gallery_sections', 'title', $gallerySection->id, 'en', $request->title);
    }

    Toastr::success(__('dashboard.updated_successfully'), __('dashboard.success'));
    return redirect()->route($this->route . '.index');
}


    
    public function deleteImage(Request $request, $id)
    {
        $gallerySection = GallerySection::findOrFail($id);
        $imageToDelete = $request->input('image_path');
    
        $existingImages = json_decode($gallerySection->multiple_images, true) ?? [];
    
        // Safety check to make sure image exists in array
        if (!in_array($imageToDelete, $existingImages)) {
            Toastr::error('Image not found in record.', 'Error');
            return back();
        }
    
        // Delete from storage
        if (is_file(public_path($imageToDelete))) {
            unlink(public_path($imageToDelete));
        }
    
        // Remove only the one image
        $updatedImages = array_filter($existingImages, function ($img) use ($imageToDelete) {
            return trim($img) !== trim($imageToDelete);
        });
    
        // Ensure it's a valid array before saving
        if (is_array($updatedImages)) {
            $gallerySection->multiple_images = json_encode(array_values($updatedImages));
            $gallerySection->save();
        }
    
        Toastr::success('One image deleted successfully.', 'Success');
        return back();
    }


    public function destroy(GallerySection $article, $id)
    {

        $article->find($id)->delete();

        Toastr::success(__('dashboard.deleted_successfully'), __('dashboard.success'));

        return redirect()->back();
    }



}
