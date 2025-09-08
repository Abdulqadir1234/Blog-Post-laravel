<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Post;
use App\Models\Setting;

class homeController
{
    public function index(){
        $posts =DB::table('posts')->count();
        return view('frontend.home.index')
        // ->with('posts',Post::orderby('created_at','DESC')->paginate('3'))
        ->with('posts',Post::latest()->paginate('3'))
        ->with('numbers',$posts)
        ->with('setting',Setting::first());
        
    }

    public function show($slug){
        $post = Post::where('slug',$slug)->first();
        return view('frontend.home.show')->with('post',$post)
        ->with('setting',Setting::first());

    }
}
