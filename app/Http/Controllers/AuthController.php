<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('user_id')) {
            return redirect()->route('admin.dashboard.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Invalid email or password.',
            ])->withInput($request->only('email'));
        }

        if ($user->status !== 'active') {
            return back()->withErrors([
                'email' => 'Your account is inactive. Please contact the administrator.',
            ])->withInput($request->only('email'));
        }

        if (!in_array($user->role, ['admin', 'manager', 'cashier'])) {
            return back()->withErrors([
                'email' => 'You are not authorised to access the POS system.',
            ])->withInput($request->only('email'));
        }

        $user->last_login_at = now();
        $user->save();

        session([
            'user_id'    => $user->id,
            'user_name'  => trim($user->first_name . ' ' . $user->last_name),
            'user_email' => $user->email,
            'user_role'  => $user->role,
        ]);

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard.index')
            ->with('success', 'Welcome back, ' . $user->first_name . '!');
    }

    public function logout(Request $request)
    {
        session()->forget(['user_id', 'user_name', 'user_email', 'user_role']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')
            ->with('success', 'You have been logged out successfully.');
    }
}
