@extends('layout')
@section('content')
<div class="row align-items-center gy-4">
<section class="col-lg-6 pe-lg-5">
    <h1>Дистанционное обучение</h1>
    <p>Повышение квалификации, профессиональная переподготовка и охрана труда</p>
    <img class="img-fluid d-none d-lg-block" src="/hero.png" alt="">
</section>
<section class="col-lg-6">
<form method="post" class="panel">
    @csrf
    <h2>{{ $register ? 'Регистрация' : 'Вход в личный кабинет' }}</h2>
    @foreach(['login'=>'Логин','name'=>'ФИО','phone'=>'Телефон','email'=>'Электронная почта','password'=>'Пароль'] as $key=>$label)
        @continue(!$register && !in_array($key,['login','password']))
        <label>{{ $label }}
            <input required class="form-control" name="{{ $key }}" type="{{ ['phone'=>'tel','email'=>'email','password'=>'password'][$key] ?? 'text' }}"
                value="{{ $key === 'password' ? '' : old($key) }}">
        </label>
        @if($register && $key==='login')<small>От 6 символов, латинские буквы и цифры</small>@endif
        @if($register && $key==='password')<small>Не менее 8 символов</small>@endif
    @endforeach
    <button class="btn btn-primary w-100 my-3">{{ $register ? 'Зарегистрироваться' : 'Войти' }}</button>
    <a href="{{ $register ? '/' : '/register' }}">{{ $register ? 'Уже зарегистрированы? Войти' : 'Еще не зарегистрированы? Регистрация' }}</a>
</form>
</section>
</div>
@endsection
