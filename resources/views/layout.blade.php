<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Учусь.РФ · Онлайн-курсы</title>
<link rel="stylesheet" href="/bootstrap.min.css">
<link rel="stylesheet" href="/portal.css">
</head>
<body>
<header class="bg-white border-bottom">
<nav class="container d-flex align-items-center justify-content-between py-3">
    <a class="brand" href="/">Учусь.РФ</a>
    @auth
    <form action="/logout" method="post">@csrf
        <span class="me-2">{{ auth()->user()->login }}</span>
        <button class="btn btn-outline-primary">Выйти</button>
    </form>
    @endauth
</nav>
</header>
<main class="container py-5">
    @if($errors->any())
        <div class="alert alert-danger" role="alert">{{ implode(' ',array_unique($errors->all())) }}</div>
    @endif
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @yield('content')
</main>
</body>
</html>
