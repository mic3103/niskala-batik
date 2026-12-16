<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validateWithBag('login', [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['username' => 'Username atau kata sandi tidak sesuai.'], 'login')
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard.index'));
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('register', [
            'username' => ['required', 'string', 'max:15', 'unique:acc,username'],
            'phoneNumber' => ['required', 'string', 'max:40', 'unique:acc,phoneNumber'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create($validated + ['role' => 'user']);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
