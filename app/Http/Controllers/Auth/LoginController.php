<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:admin,engineer',
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            $user = Auth::user();
            
            // Check if user has the correct role
            if ($user->role === $credentials['role']) {
                $request->session()->regenerate();
                
                // Redirect based on role
                if ($user->role === 'admin') {
                    return redirect()->route('admin.customers.index');
                } else {
                    return redirect()->route('engineer.tickets.index');
                }
            }
            
            Auth::logout();
            return back()->withErrors([
                'email' => 'The selected role does not match your account.',
            ])->onlyInput('email', 'role');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email', 'role');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
