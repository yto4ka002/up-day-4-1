<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'login' => ['required','string','regex:/^[A-Za-z0-9]{6,60}$/','unique:users'],
            'password' => 'required|string|min:8|max:72',
            'name' => ['required','string','max:150','regex:/^[\pL -]+$/u'],
            'email' => 'required|email|max:200|unique:users',
            'phone' => ['required','string','regex:/^\+?[\d ()-]{7,25}$/','regex:/^(?:\D*\d){7,15}\D*$/'],
        ], [
            'required' => 'Заполните все поля.',
            'login.regex' => 'Логин должен содержать от 6 до 60 латинских букв или цифр.',
            'login.unique' => 'Этот логин занят.',
            'password.min' => 'Введите не менее 8 символов пароля.',
            'phone.regex' => 'Проверьте номер телефона.',
            'email.email' => 'Проверьте адрес электронной почты.',
            'email.unique' => 'Эта почта уже зарегистрирована.',
            'name.regex' => 'Укажите ФИО буквами.',
            'max' => 'Превышена допустимая длина поля.',
        ]);
        Auth::login(User::create($data));
        $request->session()->regenerate();
        return redirect('/dashboard');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['login'=>'required|string','password'=>'required|string'],
            ['required'=>'Введите логин и пароль.']);
        if (!Auth::attempt($credentials)) {
            return back()->withInput($request->only('login'))->withErrors(['login'=>'Неверный логин или пароль.']);
        }
        $request->session()->regenerate();
        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
