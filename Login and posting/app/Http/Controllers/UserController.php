<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function login(Request $request){
        $incoming=$request->validate([
            'loginname'=>'required',
            'loginpassword'=>'required'
        ]);

        if(auth()->attempt(['name'=>$incoming['loginname'],'password'=>$incoming['loginpassword']])){
            $request->session()->regenerate();
        }
        return redirect('/');
    }
    
    public function logout(){
        auth()->logout();
        return redirect('/');
    }
    public function register(Request $request){
        $incoming=$request->validate([
            'name' => ['required','min:3','max:10',Rule::unique('users','name')],
            'email'=>['required','email',Rule::unique('users','email')],
            'password'=>['required','min:8','max:200']

        ]);
        $incoming['password']=bcrypt($incoming['password']);
        $user=User::create($incoming);
        auth()->login($user);

        return redirect('/');
    }
}

