<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\LogActivity; // TAMBAHKAN

class AuthenticatedSessionController extends Controller
{
    use LogActivity; // TAMBAHKAN
    
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }
    
    public function store(Request $request): RedirectResponse
{
    $request->validate([
        'username' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    $user = User::where('username', $request->username)->first();

    if ($user && Hash::check($request->password, $user->password)) {
        Auth::login($user);
        $request->session()->regenerate();
        
        $this->logActivity('login', 'User login ke sistem');
        
        // REDIRECT BERDASARKAN ROLE
        if ($user->role == 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        } elseif ($user->role == 'owner') {
            return redirect()->intended(route('owner.dashboard'));
        } else {
            return redirect()->intended(route('kasir.dashboard'));
        }
    }

    return back()->withErrors([
        'username' => 'Username atau password salah.',
    ])->onlyInput('username');
}
    
    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // LOG AKTIVITAS LOGOUT
        $this->logActivity('logout', 'User logout dari sistem');
        
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}