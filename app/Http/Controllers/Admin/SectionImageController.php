<?php

namespace App\Http\Controllers\Admin;

use Str;
use Toastr;
use App\Models\SectionImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File; // Import Toastr (if you're using this package)
use Intervention\Image\Facades\Image;

class SectionImageController extends Controller
{
    public function __construct()
    {
        // Module Data
        $this->title = trans_choice('dashboard.blog', 1);
        $this->route = 'admin.section_image';
        $this->view = 'admin.section_image';
        $this->path = 'section_image';
    }

    public function index()
    {
        //
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;
        $data['path'] = $this->path;

        $data['rows'] = SectionImage::orderBy('id', 'desc')->get();

        return view($this->view . '.index', $data);
    }

    public function create()
    {
        //
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;

        $data['newsletter_photos'] = SectionImage::where('status', '1')->get();

        return view($this->view . '.create', $data);
    }


    use Illuminate\Support\Str;

    public function store(Request $request)
    {
        // Validate the input fields
        $request->validate([
            'photos_path' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string',
        ]);
    
        // Handle the file upload
        $fileNameToStore = 'noimage.jpg';
        if ($request->hasFile('photos_path')) {
            $filenameWithExt = $request->file('photos_path')->getClientOriginalName();
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            $extension = $request->file('photos_path')->getClientOriginalExtension();
    
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;
    
            $path = public_path('uploads/section_image/');
            if (!File::exists($path)) {
                File::makeDirectory($path, 0777, true, true);
            }
    
            $thumbnailPath = $path . $fileNameToStore;
            Image::make($request->file('photos_path')->getRealPath())
                ->resize(448, 420, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->save($thumbnailPath);
        }
    
        // Save to database
        $newsletterPhoto = new SectionImage();
        $newsletterPhoto->photos_path = 'uploads/section_image/' . $fileNameToStore;
        $newsletterPhoto->title = $request->title;
    
        // Generate slug from title if not manually provided
        $newsletterPhoto->slug = $request->slug ?? Str::slug($request->title);
    
        $newsletterPhoto->save();
    
        Toastr::success(__('dashboard.image uploaded successfully'), __('dashboard.success'));
        return redirect()->route($this->route . '.index');
    }



    public function show(SectionImage $article, $id)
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



    public function edit(SectionImage $newsletter_photo, $id)
    {
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;
        $data['path'] = $this->path;

        // Pass the resolved model as $row
        $data['row'] = $newsletter_photo->find($id);
        $data['newsletter_photos'] = SectionImage::where('status', '1')->get();

        return view($this->view . '.edit', $data);
    }


    public function update(Request $request, $id)
    {
        // Get the existing record
        $newsletterPhoto = SectionImage::findOrFail($id);
    
        // Validate the image only
        $request->validate([
            'photos_path' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        // Delete old image if it's not the default
        $oldFilePath = public_path($newsletterPhoto->photos_path);
        if (File::exists($oldFilePath) && $newsletterPhoto->photos_path !== 'uploads/section_image/noimage.jpg') {
            File::delete($oldFilePath);
        }
    
        // Process the new image
        $filenameWithExt = $request->file('photos_path')->getClientOriginalName();
        $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
        $extension = $request->file('photos_path')->getClientOriginalExtension();
        $fileNameToStore = $filename . '_' . time() . '.' . $extension;
    
        $path = public_path('uploads/section_image/');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0777, true, true);
        }
    
        $thumbnailPath = $path . $fileNameToStore;
        Image::make($request->file('photos_path')->getRealPath())
            ->resize(448, 420, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })
            ->save($thumbnailPath);
    
        // Save new path
        $newsletterPhoto->photos_path = 'uploads/section_image/' . $fileNameToStore;
        $newsletterPhoto->save();
    
        // Flash message
        Toastr::success(__('dashboard.updated_successfully'), __('dashboard.success'));
    
        return redirect()->route($this->route . '.index');
    }








    public function destroy(SectionImage $article, $id)
    {
        // Delete Data
        $photos_path = public_path('uploads/' . $this->path . '/' . $article->photos_path);
        if (File::isFile($photos_path)) {
            File::delete($photos_path);
        }

        $article->find($id)->delete();

        Toastr::success(__('dashboard.deleted_successfully'), __('dashboard.success'));

        return redirect()->back();
    }
}
