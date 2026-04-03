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
    
    public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $user = Auth::user();

        // arahkan sesuai role
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin');
            case 'kasir':
                return redirect()->route('kasir.dashboard');
            case 'owner':
                return redirect()->route('owner');
            default:
                Auth::logout();
                return redirect()->route('login')->with('error', 'Role tidak dikenali.');
        }
    }

    return redirect()->route('login')->with('error', 'Email atau password salah!');
}
    
    public function logout(){
        Auth::logout();
        return redirect()->route('login')->with('sukses', 'anda telah berhasil logout');
    }

}