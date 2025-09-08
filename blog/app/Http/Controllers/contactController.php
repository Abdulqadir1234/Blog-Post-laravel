<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class contactController
{
    public function index(){
        return view('frontend.contact.index')->with('setting',Setting::first());

    }
}
