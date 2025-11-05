<?php

namespace App\Http\Controllers\Admin;
use Toastr;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class ApplyMailController extends Controller
{
    // public function html_email(Request $request)
    // {
       
    //     $to_email = Setting::first();
    //     $sitename = $to_email->title;
    //     $email = $to_email->email_one;

      
    //     $from_email = $request->email;

    //     $data = [
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'phone' => $request->phone,
    //         'applying_for' => $request->applying_for,
    //     ];

    //     if ($request->hasFile('cv')) {
    //         $file = $request->file('cv');
    //         $fileName = $file->getClientOriginalName();
    //         $fileMimeType = $file->getMimeType();

    //         Mail::send('web.applymail', $data, function ($message) use ($sitename, $email, $from_email, $file, $fileName, $fileMimeType) {
    //             $message->to($email, $sitename)->subject('Lalteer');
                
             
    //             $message->from('career@lalteer.com', $sitename);
    //             $message->replyTo($from_email);
    //             $message->attach($file, [
    //                 'as' => $fileName,
    //                 'mime' => $fileMimeType,
    //             ]);
    //         });
    //     } else {
    //         Mail::send('web.applymail', $data, function ($message) use ($sitename, $email, $from_email) {
    //             $message->to($email, $sitename)->subject('Lalteer');
    //             $message->from('career@lalteer.com', $sitename);
    //             $message->replyTo($from_email);
    //         });
    //     }

    //     // Success message
    //     Toastr::success(__('Your Mail Send Successfully'), __('dashboard.success'));
    //     return back();
    // }
    
    public function html_email(Request $request)
    {
        $to_email = Setting::first();
        $sitename = $to_email->title;
        $email = $to_email->email_one;
        $from_email = $request->email;
    
        $dynamic_from_email = $to_email->email_two;
    
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'applying_for' => $request->applying_for,
        ];
    
        if ($request->hasFile('cv')) {
            $file = $request->file('cv');
            $fileName = $file->getClientOriginalName();
            $fileMimeType = $file->getMimeType();
    
            Mail::send('web.applymail', $data, function ($message) use ($sitename, $email, $from_email, $file, $fileName, $fileMimeType, $dynamic_from_email) {
                $message->to($email, $sitename)
                        ->subject('Lalteer')
                        ->from($dynamic_from_email, $sitename) // <-- dynamic from email here
                        ->replyTo($from_email)
                        ->attach($file, [
                            'as' => $fileName,
                            'mime' => $fileMimeType,
                        ]);
            });
        } else {
            Mail::send('web.applymail', $data, function ($message) use ($sitename, $email, $from_email, $dynamic_from_email) {
                $message->to($email, $sitename)
                        ->subject('Lalteer')
                        ->from($dynamic_from_email, $sitename) // <-- dynamic from email here
                        ->replyTo($from_email);
            });
        }
    
        Toastr::success(__('Your Mail Send Successfully'), __('dashboard.success'));
        return back();
    }

}
