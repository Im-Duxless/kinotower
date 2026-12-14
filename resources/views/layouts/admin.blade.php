<!doctype html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Панель управления') · Kinotower</title>
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
    <script src="{{ asset('js/catalog.js') }}" defer></script>
</head>

<body>
    <a class="skip-link" href="#main">К содержимому</a>
    <header class="topbar">
        <div class="header-inner">
            <a class="brand" href="{{ route('admin.dashboard') }}"><span class="brand-mark"
                    aria-hidden="true"></span>Kinotower</a>
            <div class="header-account">
                <span class="account-name">{{ auth('admin')->user()->name ?: 'Администратор' }}</span>
                <form method="post" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="logout" type="submit">Выйти</button>
                </form>
            </div>
        </div>
    </header>
    <div class="shell">
        <aside class="sidebar">
            <nav class="navigation" aria-label="Разделы панели">
                @foreach ([['admin.dashboard', 'admin.dashboard', 'Обзор'], ['admin.films.index', 'admin.films.*', 'Фильмы'], ['admin.categories.index', 'admin.categories.*', 'Жанры'], ['admin.countries.index', 'admin.countries.*', 'Страны'], ['admin.users.index', 'admin.users.*', 'Пользователи'], ['admin.reviews.index', 'admin.reviews.*', 'Отзывы'], ['admin.ratings.index', 'admin.ratings.*', 'Оценки']] as [$route, $pattern, $label])
                    <a @class(['nav-link', 'active' => request()->routeIs($pattern)]) @if (request()->routeIs($pattern)) aria-current="page" @endif
                        href="{{ route($route) }}">{{ $label }}</a>
                @endforeach
            </nav>
        </aside>
        <main id="main" class="content">
            @if (session('success'))
                <div class="flash" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="flash error" role="alert">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="flash error" role="alert">
                    <ul>
                        @foreach ($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>

</html>
