<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Engineer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => 'required|in:admin,engineer',
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validated['role'] === 'admin') {
            if ($validated['username'] === 'admin' && $validated['password'] === 'admin123') {
                session(['role' => 'admin']);
                return redirect()->route('admin.dashboard');
            }
            return redirect()->back()->with('error', '管理员账号或密码错误');
        }

        $engineer = Engineer::where('username', $validated['username'])->first();
        if (!$engineer || !Hash::check($validated['password'], $engineer->password)) {
            return redirect()->back()->with('error', '工程师账号或密码错误');
        }

        session([
            'role' => 'engineer',
            'engineer_id' => $engineer->id,
            'engineer_name' => $engineer->name,
        ]);

        return redirect()->route('engineer.work-orders.index');
    }

    public function logout(): RedirectResponse
    {
        session()->flush();
        return redirect()->route('login');
    }
}
