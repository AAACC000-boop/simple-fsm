<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Engineer;
use App\Models\User;
use App\DTO\EngineerDTO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EngineerController extends Controller
{
    public function index()
    {
        $engineers = Engineer::with('user')->get();
        return view('admin.engineers.index', compact('engineers'));
    }

    public function create()
    {
        return view('admin.engineers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|integer|between:1,5',
            'contact_info' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        // Create user account for the engineer
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'engineer',
        ]);

        // Create engineer profile
        Engineer::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'level' => $validated['level'],
            'contact_info' => $validated['contact_info'],
        ]);

        return redirect()->route('admin.engineers.index')->with('success', 'Engineer created successfully.');
    }

    public function show(Engineer $engineer)
    {
        $engineer->load('user');
        return view('admin.engineers.show', compact('engineer'));
    }

    public function edit(Engineer $engineer)
    {
        $engineer->load('user');
        return view('admin.engineers.edit', compact('engineer'));
    }

    public function update(Request $request, Engineer $engineer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|integer|between:1,5',
            'contact_info' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $engineer->user->id,
            'password' => 'nullable|string|min:8',
        ]);

        // Update user account
        $engineer->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Update password if provided
        if (isset($validated['password'])) {
            $engineer->user->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        // Update engineer profile
        $engineer->update([
            'name' => $validated['name'],
            'level' => $validated['level'],
            'contact_info' => $validated['contact_info'],
        ]);

        return redirect()->route('admin.engineers.index')->with('success', 'Engineer updated successfully.');
    }

    public function destroy(Engineer $engineer)
    {
        // Delete user account
        $engineer->user->delete();
        
        // Delete engineer profile
        $engineer->delete();
        
        return redirect()->route('admin.engineers.index')->with('success', 'Engineer deleted successfully.');
    }
}
