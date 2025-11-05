<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Slider;
use Toastr;
use Image;
use File;

class SliderController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Module Data
        $this->title = trans_choice('dashboard.slider', 1);
        $this->route = 'admin.slider';
        $this->view = 'admin.slider';
        $this->path = 'slider';
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;
        $data['path'] = $this->path;

        $data['rows'] = Slider::orderBy('id', 'desc')->get();

        return view($this->view . '.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|file|mimes:jpg,jpeg,png,gif,mp4,avi,mov,mkv,flv',
        ]);

        $fileNameToStore = 'noimage.jpg';

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filenameWithExt = $file->getClientOriginalName();
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();

            $fileNameToStore = $filename . '_' . time() . '.' . $extension;

            $path = public_path('uploads/' . $this->path . '/');
            if (!File::exists($path)) {
                File::makeDirectory($path, 0777, true, true);
            }

            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                $imagePath = $path . $fileNameToStore;
                $img = Image::make($file->getRealPath())
                    ->fit(1920, 800, function ($constraint) {
                        $constraint->upsize();
                    })
                    ->save($imagePath);
            } elseif (in_array($extension, ['mp4', 'avi', 'mov', 'mkv', 'flv'])) {
                $file->move($path, $fileNameToStore);
            }
        }

        $slug = Str::slug($request->title, '-');
        // Check if slug already exists
        $count = Slider::where('slug', $slug)->count();
        if ($count > 0 || empty($slug)) {
            $slug .= '-' . time(); // append timestamp to make it unique
        }

        $slider = new Slider;
        $slider->title = $request->title;
        $slider->slug = $slug;
        $slider->description = $request->description;
        $slider->short_description = $request->short_description;
        $slider->image_path = $fileNameToStore;
        $slider->link = $request->link;
        $slider->save();

        Toastr::success(__('dashboard.created_successfully'), __('dashboard.success'));

        return redirect()->back();
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Slider $slider)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Slider $slider)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Slider $slider)
    {
        // Field Validation
        $request->validate([
            'title' => 'nullable|max:191|unique:sliders,title,' . $slider->id,
            'image' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,avi,mov,mkv,flv',
            'title_bn' => 'nullable|max:191',
            'description_bn' => 'nullable',
            'short_description_bn' => 'nullable',
            'title' => 'nullable|max:191',
            'description' => 'nullable',
            'short_description' => 'nullable',
        ]);

        // Keep existing file if no new one is uploaded
        $fileNameToStore = $slider->image_path;

        // Check if a new file is uploaded
        if ($request->hasFile('image')) {
            $file_path = public_path('uploads/' . $this->path . '/' . $slider->image_path);
            if (File::isFile($file_path)) {
                File::delete($file_path);
            }

            // Process the new file
            $file = $request->file('image');
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;

            // Define the upload path
            $path = public_path('uploads/' . $this->path . '/');
            if (!File::exists($path)) {
                File::makeDirectory($path, 0777, true, true);
            }

            // Resize and save image
            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                Image::make($file->getRealPath())
                    ->fit(1920, 800, function ($constraint) {
                        $constraint->upsize();
                    })
                    ->save($path . $fileNameToStore);
            } elseif (in_array($extension, ['mp4', 'avi', 'mov', 'mkv', 'flv'])) {
                $file->move($path, $fileNameToStore);
            }
        }

        $slug = Str::slug($request->title, '-');
        // Check if slug already exists
        $count = Slider::where('slug', $slug)->count();
        if ($count > 0 || empty($slug)) {
            $slug .= '-' . time(); // append timestamp to make it unique
        }


        // Update the default (English) content in sliders table
        $slider->title = $request->title;
        $slider->slug = $slug;
        $slider->description = $request->description;
        $slider->short_description = $request->short_description;
        $slider->image_path = $fileNameToStore;
        $slider->link = $request->link;
        $slider->status = $request->status;
        $slider->save();

        // Store translations for Bengali (bn) in translations table
        if ($request->has('title_bn')) {
            storeTranslation('sliders', 'title', $slider->id, 'bn', $request->title_bn);
        }

        if ($request->has('description_bn')) {
            storeTranslation('sliders', 'description', $slider->id, 'bn', $request->description_bn);
        }

        if ($request->has('short_description_bn')) {
            storeTranslation('sliders', 'short_description', $slider->id, 'bn', $request->short_description_bn);
        }

        // Only update translation for English if necessary (to avoid overwriting existing content)
        if ($request->has('title')) {
            storeTranslation('sliders', 'title', $slider->id, 'en', $request->title);
        }

        if ($request->has('description')) {
            storeTranslation('sliders', 'description', $slider->id, 'en', $request->description);
        }

        if ($request->has('short_description')) {
            storeTranslation('sliders', 'short_description', $slider->id, 'en', $request->short_description);
        }

        // Flash success message
        Toastr::success(__('dashboard.updated_successfully'), __('dashboard.success'));

        return redirect()->back();
    }







    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Slider $slider)
    {
        // Delete Data
        $image_path = public_path('uploads/' . $this->path . '/' . $slider->image_path);
        if (File::isFile($image_path)) {
            File::delete($image_path);
        }

        $slider->delete();

        Toastr::success(__('dashboard.deleted_successfully'), __('dashboard.success'));

        return redirect()->back();
    }
}
