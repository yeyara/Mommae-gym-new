<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesiController extends Controller
{
    function index()
    {
        return view('login');
    }
    
    public function login(Request $request){
       $request->validate([
           'email'=>'required',
           'password'=>'required'
       ],[
        'email.required'=>'Email wajib diisi',
        'password.required'=>'Password wajib diisi',
       ]);

       $checklogin = [
        'email' => $request->email,
        'password' => $request->password,
       ];

       if(Auth::attempt($checklogin)){
        $role = Auth::user()->role;
        if($role == 'admin'){
            return redirect()->route('admin');
        }else if($role == 'owner'){
            return redirect()->route('owner');
        }
        else if($role == 'kasir'){
            return redirect()->route('kasir');
        }else{
            return redirect()->back()->with('error', 'Role tidak ditemukan');
        }
    }else{
        return redirect()->back()->with('error', 'Email atau Password salah');
    }
    }
    
    public function logout(){
        Auth::logout();
        return redirect()->route('login')->with('sukses', 'anda telah berhasil logout');
    }
}