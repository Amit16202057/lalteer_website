<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;


class LanguageController extends Controller
{
    public function setLanguage($value)
    {

            session(['lang' => $value]);


        return redirect()->back();
    }
}
