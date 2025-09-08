<?php

namespace App\Http\Controllers\backend;

use Illuminate\Http\Request;
use App\Models\Setting;

class settingController
{
    public function index(){
        return view('backend.setting.index')->with('setting',Setting::first());
    }
    public function store(Request $request){
      $request->validate([
        'logo'=>'image',
        'facebook'=>'nullable|url',
        'twitter'=>'nullable|url',
        'email'=>'nullable|email'

      ]);
       $image_new_name ='';
       if($request->has('logo')){
      //  unlink('upload/'.$request->logo);
        $logo = $request->logo;
        $image_new_name = time().$logo->getClientOriginalName();
        $logo->move('upload',$image_new_name);
       }

      Setting::where('id','1')->update([
        'logo'=>$image_new_name,
        'facebook'=>$request->facebook,
        'twitter'=>$request->twitter,
        'email'=>$request->email,
        'phone'=>$request->phone,
        'adress'=>$request->adress]);
      return redirect()->back();
    }
   
}
