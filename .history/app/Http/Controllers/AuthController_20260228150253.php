<?php

namespace App\Http\Controllers;

use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(){
        return view("login");
    }

    public function register(){
        return view("register");

    }

    public function loginPost(Request $request){
        $user = $request->validate([
            "email" => "required|email",
            "password" => "required"
        ]);

        if (Auth::attempt($user)){
            return redirect()->route('genre.index')->with('succes', 'login succes');

        } else {
            return back()->withErrors(["email" => "invalid credentisals"])->withInput();
        }


    }
}
