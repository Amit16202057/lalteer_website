<?php

namespace App\Http\Controllers\Admin;

use App\Models\CareerIndex;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Toastr;
use Image;
use File;


class CareerIndexController extends Controller
{
    public function __construct()
    {
        // Module Data
        $this->title = trans_choice('dashboard.career_index', 1);
        $this->route = 'admin.career_index';
        $this->view = 'admin.career_index';
        $this->path = 'career_index';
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

        $data['rows'] = CareerIndex::orderBy('id', 'desc')->get();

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
        // Field Validation
        $request->validate([
            'title_one' => 'required|max:191',
            'short_desc' => 'required',
            'long_desc' => 'required',
            'title_two' => 'required'
        ]);


        // Insert Data
        $testimonial = new CareerIndex();
        $testimonial->title_one = $request->title_one;
        $testimonial->short_desc = $request->short_desc;
        $testimonial->long_desc = $request->long_desc;
        $testimonial->title_two = $request->title_two;
        $testimonial->save();


        Toastr::success(__('dashboard.created_successfully'), __('dashboard.success'));

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(CareerIndex $info)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(CareerIndex $info)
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
    public function update(Request $request, $id)
    {
        // Field Validation
        $request->validate([
            'title_one' => 'required|max:191',
            'short_desc' => 'required',
            'long_desc' => 'required',
            'title_two' => 'required'
        ]);
    
        // ✅ Update Data
        $info = CareerIndex::findOrFail($id);
        $info->title_one = $request->title_one;
        $info->short_desc = $request->short_desc;
        $info->long_desc = $request->long_desc;
        $info->title_two = $request->title_two;
        $info->save();
    
        // ✅ Store translations
        if ($request->has('title_one_bn')) {
            storeTranslation('career_indices', 'title_one', $info->id, 'bn', $request->title_one_bn);
        }
    
        if ($request->has('short_desc_bn')) {
            storeTranslation('career_indices', 'short_desc', $info->id, 'bn', $request->short_desc_bn);
        }
    
        if ($request->has('long_desc_bn')) {
            storeTranslation('career_indices', 'long_desc', $info->id, 'bn', $request->long_desc_bn);
        }
    
        if ($request->has('title_two_bn')) {
            storeTranslation('career_indices', 'title_two', $info->id, 'bn', $request->title_two_bn);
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
    public function destroy($id)
    {

        $data = CareerIndex::findOrFail($id);
        $data->delete();

        Toastr::success(__('dashboard.deleted_successfully'), __('dashboard.success'));

        return redirect()->back();
    }
}
