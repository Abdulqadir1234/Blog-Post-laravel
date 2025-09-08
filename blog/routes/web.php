<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\backend\postController;
use App\Http\Controllers\homeController;
use App\Http\Controllers\contactController;
use App\Http\Controllers\backend\aboutController;
use App\Http\Controllers\backend\settingController;
use App\Http\Controllers\AboutController as frontAboutController;

// route::get('/',[homeController::class,'index'])->name('home');
route::get('home',[homeController::class,'index'])->name('home');
route::get('posts/{slug}',[homeController::class,'show'])->name('home.show');

Route::get('/dashboard', function () {
    return view('backend.dashboard.index');
})->name('dashboard');

route::get('about',[frontAboutController::class,'index'])->name('about');
route::get('admin/index/about',[AboutController::class,'index'])->name('about.index');
route::post('admin/about',[AboutController::class,'store'])->name('about.store');

route::get('setting',[settingController::class,'index'])->name('setting.index');
route::post('admin/setting',[settingController::class,'store'])->name('setting.store');



 route::resource('post',postController::class);
 route::get('post/delete/{id}',[postController::class ,'destroy'])->name('delete');
 route::get('force_delete/{id}',[postController::class ,'delete'])->name('force_delete');
 route::get('restore/{id}',[postController::class ,'restore'])->name('post.restore');
 route::get('trash',[postController::class ,'trash'])->name('post.trash');


 route::middleware('Setlang')->group(function(){

route::get('contact',[contactController::class,'index'])->name('contact.index');


    route::get('setlang/{lang}',function($lang){
        Session::put('lang',$lang);
        return redirect()->back();
     });
 });

 



