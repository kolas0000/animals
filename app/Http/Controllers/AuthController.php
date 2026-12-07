<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class authController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'min:5', 'unique:users,username'],
            'fullname' => ['required'],
            'phone' => ['required', 'unique:users,phone', 'regex:/^8-[0-9]{3}-[0-9]{3}-[0-9]{4}$/'],
            'email' => ['required', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'birthday' => ['required', 'date', 'before:-18 years'],
        ],
            [
                'login.required' => 'Логин обязательный!',
                'fullname.required' => 'ФИО обязательное!',
                'phone.required' => 'Телефон обязательный!',
                'email.required' => 'Почта обязательная!',
                'password.required' => 'Пароль обязательный!',
                'birthday.required' => 'Дата рождения обязатльная!',

                'phone.regex' => 'Введите, пожалуйста, 8-XXX-XXX-XXXX!',

                'login.min' => 'В логине минимум 5 символов!',
                'password.min' => 'В пароле минимум 6 символов!',
            ]);

        $user = User::create([
            'username' => $data['login'],
            'fullname' => $data['fullname'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'birthday' => $data['birthday'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($data)) {
            $request->session()->regenerate();

            return redirect('/');
        }

        return redirect('/auth.login')->withErrors([
            'username' => 'Неверный логин или пароль',
        ])->onlyInput('login');
    }
}
