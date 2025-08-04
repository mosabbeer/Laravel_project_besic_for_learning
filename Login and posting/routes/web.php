<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Models\Post;


Route::get('/',function(){
    // this is for all user
   //  $posts=Post::all();
   // for logged in user
  // $posts=Post::where('user_id',auth()->id())->get();
  //using usermodel
  $posts=[];
  if(auth()->check()){
   $posts=auth()->user()->userCoolPost()->latest()->get();
  }
    return view('home',['posts'=>$posts]);
});

Route::POST('/register',[UserController::class,'register']);
Route::POST('/logout',[UserController::class,'logout']);
Route::POST('/login',[UserController::class,'login']);

//blog post related routes
Route::POST('create-post',[PostController::class,'createPost']);
Route::get('/edit-post/{post}',[PostController::class,'showeditscreen']);
Route::put('/edit-post/{post}',[PostController::class,'actuallyupdatepost']);
Route::delete('/delete-post/{post}',[PostController::class,'deletepost']);