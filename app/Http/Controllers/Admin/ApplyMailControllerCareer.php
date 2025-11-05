<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Mail;


class ApplyMailController extends Controller
{

    public function html_email(Request $request)
    {
        //Fetch data from General setting
        $to_email = Setting::first();
        dd($to_email);
        $sitename = $to_email->site_name;
        $email = $to_email->email;
        //fetch data from user email
        $from_email = $request->email;
       

        $data = array('name' => $request->name, 'email' => $request->email, 'phone' => $request->phone);

        if ($request->hasFile('cv')) {
            $file = $request->file('cv');

           
            $fileName = $file->getClientOriginalName();
            $fileMimeType = $file->getMimeType();

            Mail::send('applymail', $data, function ($message) use ($sitename, $email, $from_email, $file, $fileName, $fileMimeType) {
                $message->to($email, $sitename)->subject('Baganbari Mail');
                $message->from($from_email, $sitename);

               
                $message->attach($file, [
                    'as' => $fileName,
                    'mime' => $fileMimeType,
                ]);
            });
        } else {
       
            Mail::send('applymail', $data, function ($message) use ($sitename, $email, $from_email) {
                $message->to($email, $sitename)->subject('Baganbari Mail');
                $message->from($from_email, $sitename);
            });
        }
    
        Toastr::success('Mail Sent Successfully', 'success');
        return back();
    }
}