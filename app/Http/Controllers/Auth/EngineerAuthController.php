<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Engineer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class EngineerAuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.engineer-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        $engineer = Engineer::where('username', $credentials['username'])->first();

        if ($engineer && Hash::check($credentials['password'], $engineer->password)) {
            $request->session()->put('engineer_id', $engineer->id);
            $request->session()->put('engineer_name', $engineer->name);
            $request->session()->put('engineer_level', $engineer->level);
            return redirect()->intended(route('engineer.dashboard'));
        }

        return redirect()->back()
            ->with('error', '用户名或密码错误')
            ->withInput();
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['engineer_id', 'engineer_name', 'engineer_level']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('engineer.login');
    }
}
