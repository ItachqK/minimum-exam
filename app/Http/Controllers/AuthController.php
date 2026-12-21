<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $credentials = [
            config('site.user.login') => $data['login'],
            config('site.user.password') => $data['password'],
        ];

        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages(['login' => 'Неверный логин или пароль.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(
            Auth::user()->isAdmin() ? route('admin.index') : route('applications.index')
        );
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:5', 'max:150'],
            'login' => ['required', 'regex:/^[A-Za-z0-9]{6,}$/', 'max:60'],
            'phone' => ['required', 'regex:/^[0-9+()\-\s]{10,20}$/'],
            'email' => ['required', 'email', 'max:120'],
            'password' => ['required', 'string', 'min:8', 'regex:/[A-Za-z]/', 'regex:/\d/', 'confirmed'],
        ]);

        if (User::where(config('site.user.login'), $data['login'])->exists()) {
            throw ValidationException::withMessages(['login' => 'Такой логин уже занят.']);
        }

        $user = new User();
        $user->{config('site.user.name')} = $data['name'];
        $user->{config('site.user.login')} = $data['login'];
        $user->{config('site.user.phone')} = $data['phone'];
        $user->{config('site.user.email')} = $data['email'];
        $user->{config('site.user.password')} = $data['password'];
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('applications.index')->with('success', 'Аккаунт создан.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
