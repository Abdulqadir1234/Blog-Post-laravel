<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About;
use App\Models\Setting;
class aboutController
{
    public function index(){
        $about = About::first();
        return view('frontend.about.index')
        ->with('abouts',$about)
        ->with('setting',Setting::first());
        ;
    }
}
