<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\ContactFaq;
use Toastr;

class ContactFaqController extends Controller
{
    public function __construct()
    {
        // Module Data
        $this->title = trans_choice('dashboard.faq', 1);
        $this->route = 'admin.contact_faq';
        $this->view = 'admin.contact_faq';
        $this->path = 'contact_faq';
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;
        $data['path'] = $this->path;

        $data['rows'] = ContactFaq::orderBy('id', 'desc')->get();

        return view($this->view . '.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;

        return view($this->view . '.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:255|unique:contact_faqs,question',
            'answer' => 'required|string',
        ]);

        $faq = new ContactFaq();
        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->save();

        Toastr::success(__('dashboard.created_successfully'), __('dashboard.success'));
        return redirect()->route($this->route . '.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;
        $data['path'] = $this->path;
        $data['row'] = ContactFaq::findOrFail($id);

        return view($this->view . '.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data['title'] = $this->title;
        $data['route'] = $this->route;
        $data['view'] = $this->view;
        $data['path'] = $this->path;
        $data['row'] = ContactFaq::findOrFail($id);

        return view($this->view . '.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $faq = ContactFaq::findOrFail($id);

        $request->validate([
            'question' => [
                'required',
                'string',
                'max:255',
                Rule::unique('contact_faqs', 'question')->ignore($id),
            ],
            'answer' => 'required|string',
        ]);

        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->save();

        Toastr::success(__('dashboard.updated_successfully'), __('dashboard.success'));
        return redirect()->route($this->route . '.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $faq = ContactFaq::findOrFail($id);
        $faq->delete();

        Toastr::success(__('dashboard.deleted_successfully'), __('dashboard.success'));
        return redirect()->route($this->route . '.index');
    }
}
