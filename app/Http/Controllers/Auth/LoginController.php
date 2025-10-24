<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect based on role
            if ($user->isSuperAdmin()) {
                return redirect()->intended('/admin');
            } elseif ($user->isAdmin()) {
                return redirect()->intended('/admin');
            } elseif ($user->isHotelAdmin()) {
                return redirect()->intended('/admin');
            } elseif ($user->isGuide()) {
                return redirect()->intended('/admin');
            } elseif ($user->isGuest()) {
                return redirect()->intended('/');
            }

            // Default fallback
            return redirect()->intended('/');
        }

        throw ValidationException::withMessages([
            'email' => [trans('auth.failed')],
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
