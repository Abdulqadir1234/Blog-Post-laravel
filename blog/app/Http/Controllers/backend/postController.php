<?php

namespace App\Http\Controllers\backend;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Post;
use App\Models\Setting;
use Str;

class postController 
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        
        return view('backend.post.index')
        ->with('posts',Post::paginate('5'))
        ->with('setting',Setting::first())
        ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.post.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tittle'=> 'required | max:40',
            'sub_tittle'=> 'required | max:40',
            'description'=> 'required'
        ]);

        Post::create(['tittle'=>$request->tittle ,'sub_tittle'=>$request->sub_tittle ,'description'=>$request->description,'slug'=>Str::slug($request->tittle)]);
        Session::flash('success','your post created successfully');

        return redirect()->route('post.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('backend.post.edit')->with('post',$post);
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,Post $post)
    {
        $request->validate([
            'tittle'=> 'required | max:40',
            'sub_tittle'=> 'required | max:40',
            'description'=> 'required'
        ]);
      
        $post->tittle = $request->tittle;
        $post->sub_tittle = $request->sub_tittle;
        $post->description = $request->description;
        $post->slug = Str::slug($request->tittle);
        Session::flash('success','your post updated successfully');
        $post->save();
        return redirect()->route('post.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post=Post::find($id);
        $post->delete();
        return redirect()->route('post.index');
    }


    public function trash(){
        return view('backend.post.trash')
          ->with('posts',Post::onlyTrashed()->paginate('10'));
        ;
    }
    public function delete($id){
         $post = Post::withTrashed()->where('id',$id)->first();
         $post->forceDelete();
         return redirect()->route('post.trash');
    }
    public function restore($id){
        $post = Post::withTrashed()->where('id',$id)->first();
        $post->restore();
        return redirect()->route('post.index');
 
    }
}
