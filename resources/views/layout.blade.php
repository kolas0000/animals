<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap-grid.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap-utilities.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap-reboot.css') }}" rel="stylesheet">
    <title>Document</title>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body>
    <div class="d-flex flex-column min-vh-100">
    <nav class="navbar sm:navbar-expand">

        <div class="container site-navbar d-flex justify-content-between">
            <a class="navbar-brand d-flex align-items-center" href="{{route('index')}}">
                <img src="{{asset('images/logo.png')}}" alt="Logo" width="30" height="30">
                <span> Найдёныш </span>
            </a>
            <div>
                <ul class="navbar-nav site-links">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{ route('animals') }}">Животные</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('shalters') }}">Приюты</a>
                    </li>
                </ul>
            </div>

            <div class="site-actions">
                <ul class="navbar-nav">
                    @guest
                    <li class="nav-item">
                        <a class="btn-outline theme-inverse btn-black" href="auth.login">Войти</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn-outline theme-inverse btn-black" href="{{route('register')}}">Разместить приют</a>
                    </li>
                    @endguest
                    @auth
                    <li class="nav-item">
                        <a class="btn-outline theme-inverse btn-black" href="{{route('home')}}">Личный кабинет</a>
                    </li>
                    <li class="nav-item">
                        <form action="{{asset('logout')}}" method="post">
                        @csrf
                        <input type="submit" class="btn-outline theme-inverse btn-black" value="Выйти">
                        </form>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>

    </nav>

    @yield('content')

    <footer class="container-fluid mt-auto pt-6 pb-4 ">
        
        <div class="container">
            <div class="d-flex justify-content-between align-items-start">
                <div class="footer-brand">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{asset('images/logo-second.png')}}" alt="Logo" width="30" height="30">
                <span> Найдёныш </span>
            </a>
            <p class="footer-description mt-3">Сервис, который связывает приюты,<br>
            животных и ветеринаров с<br>
                людьми, готовыми взять питомца домой.</p>
            </div>
            <div>
                <ul class="navbar-nav site-links">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="/">Пользователям</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('animals')}}">Найти животное</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ auth()->check() ? route('requests') : route('login') }}">Мои заявки</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ auth()->check() ? route('requests') : route('login') }}">Оставить отзыв</a>
                    </li>
                </ul>
            </div>
 
          <div>
                <ul class="navbar-nav site-links">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="/">Организациям</a>
                    </li>
                    <li class="nav-item">
                        @guest
                            <a class="nav-link" href="{{ route('register') }}">Разместить приют</a>
                        @else
                            @if (auth()->user()->role_id == 3)
                                @if (auth()->user()->shelters()->exists())
                                    <a class="nav-link" href="{{ route('shelter.pets') }}">Мой приют</a>
                                @else
                                    <a class="nav-link" href="{{ route('shelter.create') }}">Разместить приют</a>
                                @endif
                            @else
                                <a class="nav-link" href="{{ route('role-form.create') }}">Стать владельцем приюта</a>
                            @endif
                        @endguest
                    </li>

                </ul>
            </div>

            </div>
            <p class="mt-3 mb-0">© 2026 Найдёныш</p>
        </div>

    </footer>
    </div>
</body>
<script type="module" src="{{asset('js\bootstrap.bundle.min.js')}}"></script>
</html>