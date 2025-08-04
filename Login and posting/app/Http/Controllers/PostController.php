<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
  public function deletepost(Post $post){
     if(auth()->user()->id === $post['user_id']){
        $post->delete();
     }
     return redirect('/');

  }  
    public function actuallyupdatepost(Post $post,Request $request){
         if(auth()->user()->id!==$post['user_id']){
            return redirect('/');
        }
        $incoming=$request->validate([
            'title'=>'required',
            'body'=>'required'
        ]);

         $incoming['title']=strip_tags($incoming['title']);
        $incoming['body']=strip_tags($incoming['body']);

        $post->update($incoming);
        return redirect('/');
    }
    public function showeditscreen(Post $post){
        if(auth()->user()->id!==$post['user_id']){
            return redirect('/');
        }
        return view('edit-post',['post'=>$post]);
    }
    public function createPost(Request $request){
        $incoming=$request->validate([
            'title'=>'required',
            'body'=>'required'
        ]);
        $incoming['title']=strip_tags($incoming['title']);
        $incoming['body']=strip_tags($incoming['body']);
        $incoming['user_id']=auth()->id();
        Post::create($incoming);
        return redirect('/');
    }
}
