<?php

namespace App\Http\Controllers\Admin;

use Str;
use Toastr;
use Illuminate\Http\Request;
use App\Models\AboutCatalogueTwoPdfBangla;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class AboutCataloguTwoPdfBanglaController extends Controller
{
    public function __construct()
    {
        // Module Data
        $this->title = trans_choice('dashboard.blog', 1);
        $this->route = 'admin.about_catalogue_two_pdf_bangla';
        $this->view = 'admin.about_catalogue_two_pdf_bangla';
        $this->path = 'about_catalogue_two_pdf_bangla';
    }

    public function index()
    {
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;
        $data['path'] = $this->path;

        $data['rows'] = AboutCatalogueTwoPdfBangla::orderBy('id', 'desc')->get();

        return view($this->view . '.index', $data);
    }

    public function create()
    {
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;

        $data['newsletter_photos'] = AboutCatalogueTwoPdfBangla::where('status', '1')->get();

        return view($this->view . '.create', $data);
    }


    public function store(Request $request)
    {
        // Validate the PDF input
        $request->validate([
            'pdfs_path' => 'required|mimes:pdf|max:20480', // Max 20MB
        ]);
    
        // Handle the file upload
        if ($request->hasFile('pdfs_path')) {
            // Get original filename and extension
            $filenameWithExt = $request->file('pdfs_path')->getClientOriginalName();
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            $extension = $request->file('pdfs_path')->getClientOriginalExtension();
    
            // Create a unique filename
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;
    
            // Create the upload directory if it doesn't exist
            $path = public_path('uploads/about_catalogue_two_pdf_bangla/');
            if (!File::exists($path)) {
                File::makeDirectory($path, 0777, true, true);
            }
    
            // Move the uploaded file to the directory
            $request->file('pdfs_path')->move($path, $fileNameToStore);
        } else {
            $fileNameToStore = null; // Just in case
        }
    
        // Save the file path to the database
        $pdfUpload = new AboutCatalogueTwoPdfBangla();
        $pdfUpload->pdfs_path = 'uploads/about_catalogue_two_pdf_bangla/' . $fileNameToStore;
        $pdfUpload->save();
    
        // Show success message
        Toastr::success(__('dashboard.pdf uploaded successfully'), __('dashboard.success'));
    
        // Redirect back
        return redirect()->route($this->route . '.index');
    }


    public function show(AboutCatalogueTwoPdfBangla $article, $id)
    {

    }



    public function edit(AboutCatalogueTwoPdfBangla $newsletter_photo, $id)
    {
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;
        $data['path'] = $this->path;

        // Pass the resolved model as $row
        $data['row'] = $newsletter_photo->find($id);

        return view($this->view . '.edit', $data);
    }


    public function update(Request $request, $id)
    {
        // Validate the PDF input
        $request->validate([
            'pdfs_path' => 'nullable|mimes:pdf|max:20480', // Optional, max 20MB
        ]);
    
        // Find the existing record
        $pdfEntry = AboutCatalogueTwoPdfBangla::findOrFail($id);
    
        // Handle new file upload if provided
        if ($request->hasFile('pdfs_path')) {
            // Delete old file if it exists
            if (File::exists(public_path($pdfEntry->pdfs_path))) {
                File::delete(public_path($pdfEntry->pdfs_path));
            }
    
            // Upload new file
            $filenameWithExt = $request->file('pdfs_path')->getClientOriginalName();
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            $extension = $request->file('pdfs_path')->getClientOriginalExtension();
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;
    
            $path = public_path('uploads/about_catalogue_two_pdf_bangla/');
            if (!File::exists($path)) {
                File::makeDirectory($path, 0777, true, true);
            }
    
            $request->file('pdfs_path')->move($path, $fileNameToStore);
    
            // Update path in DB
            $pdfEntry->pdfs_path = 'uploads/about_catalogue_two_pdf_bangla/' . $fileNameToStore;
        }
    
        // Save changes
        $pdfEntry->save();
    
        // Show success message
        Toastr::success(__('dashboard.pdf updated successfully'), __('dashboard.success'));
    
        return redirect()->route($this->route . '.index');
    }




    public function destroy(AboutCatalogueTwoPdfBangla $article, $id)
    {

    }
}
