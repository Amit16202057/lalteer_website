<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Career;
use Illuminate\Support\Str;
use Toastr;


class CareerController extends Controller
{
     public function __construct()
    {
        // Module Data
        $this->title ='career';
        $this->route = 'admin.career';
        $this->view = 'admin.career';
        $this->path = 'career';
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

        $data['rows'] = Career::orderBy('id', 'asc')->get();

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
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;

        return view($this->view . '.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
    

        // Insert Data
        $career = new Career;
        $career->title = $request->title;
        $career->slug = Str::slug($request->title, '-');
        $career->location = $request->location;
        $career->department = $request->department ;
        $career->type = $request->type ;
        $career->job_description = $request->job_description;
        $career->save();

        Toastr::success(__('dashboard.created_successfully'), __('dashboard.success'));

        return redirect()->route($this->route . '.index');
    }



    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Career $career)
    {
        //
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;
        $data['path'] = $this->path;

        $data['row'] = $career;

        return view($this->view . '.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Career $career)
    {
        //
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;
        $data['path'] = $this->path;

        $data['row'] = $career;
  

        return view($this->view . '.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Career $career)
    {
      
        $career->title = $request->title;
        $career->slug = Str::slug($request->title, '-');
        $career->location = $request->location;
        $career->department = $request->department ;
        $career->type = $request->type ;
        $career->job_description = $request->job_description;
        $career->save();
        
        // Store translations for Bengali (bn) in translations table
        if ($request->has('title_bn')) {
            storeTranslation('careers', 'title', $career->id, 'bn', $request->title_bn);
        }
        
        if ($request->has('job_description_bn')) {
            storeTranslation('careers', 'job_description', $career->id, 'bn', $request->job_description_bn);
        }
    
        if ($request->has('location_bn')) {
            storeTranslation('careers', 'location', $career->id, 'bn', $request->location_bn);
        }
    
        if ($request->has('department_bn')) {
            storeTranslation('careers', 'department', $career->id, 'bn', $request->department_bn);
        }
        
        if ($request->has('type_bn')) {
            storeTranslation('careers', 'type', $career->id, 'bn', $request->type_bn);
        }

        Toastr::success(__('dashboard.updated_successfully'), __('dashboard.success'));

        return redirect()->back();
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Career $career)
    {
       
        $career->delete();

        Toastr::success(__('dashboard.deleted_successfully'), __('dashboard.success'));

        return redirect()->back();
    }
}
