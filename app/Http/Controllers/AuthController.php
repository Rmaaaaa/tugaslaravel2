<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use App\Models\User; 

class AuthController extends Controller
{
    public function login() {
        return view('login');
    }

    public function auth(Request $request) {

        $data = $request->only('email','password');

        if (Auth::attempt($data)) {
            return redirect('/home'); 
        }

        return back()->with('error','Email / Password salah'); 
    }

    public function registration() {
        return view('register');
    }

    public function register(Request $request) {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password)
        ]);

        return back()->with('success','User berhasil ditambahkan');
    }

    public function home() {
        if (!Auth::check()) {
            return redirect('/login');
        }

        return view('home');
    }

    public function logout() {
        Auth::logout();
        return redirect('/login');
    }
}