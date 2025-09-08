<?php

namespace App\Http\Controllers\backend;
use Illuminate\Support\Facades\DB;


use Illuminate\Http\Request;
use App\Models\About;
use App\Models\Setting;

class aboutController
{
    public function index(){
        return view('backend.about.index')
        ->with('abouts',DB::table('abouts')->first())
        ->with('setting',Setting::first());
    }
    public function store(Request $request){
        $request->validate([
            'tittle'=>'required',
            'sub_tittle'=>'required',
            'description'=>'required'
        ]);

         About::where('id',1)->update(['tittle'=>$request->tittle,'sub_tittle'=>$request->sub_tittle,'description'=>$request->description]);
         return redirect()->back();
    }
}
