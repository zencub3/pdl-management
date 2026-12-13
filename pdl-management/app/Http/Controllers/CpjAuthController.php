<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CpjAuthController extends Controller
{
    public function showLogin()
    {
        return view('cpj.auth.login');
    }

    public function showRegister()
    {
        return view('cpj.auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email'
            ],
            'role' => [
                'required',
                Rule::in([
                    'paralegal',
                    'rehabilitation',
                    'records'
                ])
            ],
            'password' => [
                'required',
                'string',
                'min:12',
                'max:72',
                'confirmed'
            ],
        ]);

        $user = new User();

        $user->forceFill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'status' => 'pending',
        ])->save();

        return redirect()
            ->route('cpj.login')
            ->with(
                'success',
                'Account submitted. Please wait for Paralegal approval.'
            );
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['status'] = 'approved';

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Invalid credentials or account not approved.'
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('cpj.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('cpj.login');
    }
}
