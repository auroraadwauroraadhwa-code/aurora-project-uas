<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>NutriPlan</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body style="background-color:#F8F5E9;">

<div id="app">

    <nav class="navbar navbar-expand-lg navbar-dark shadow"
         style="background-color:#4F6F52;">

        <div class="container">

            <a class="navbar-brand fw-bold text-white"
               href="{{ url('/') }}">
                🥗 NutriPlan
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse"
                 id="navbarSupportedContent">

                {{-- MENU KIRI --}}
                <ul class="navbar-nav me-auto">

                    @auth

                        @if(Auth::user()->role == 'admin')

                            <li class="nav-item mx-1">
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'fw-bold text-warning' : 'text-white' }}"
                                   href="{{ route('admin.dashboard') }}">
                                    Dashboard
                                </a>
                            </li>

                            <li class="nav-item mx-1">
                                <a class="nav-link {{ request()->routeIs('kategori.*') ? 'fw-bold text-warning' : 'text-white' }}"
                                   href="{{ route('kategori.index') }}">
                                    Kategori
                                </a>
                            </li>

                            <li class="nav-item mx-1">
                                <a class="nav-link {{ request()->routeIs('menu-makanan.*') ? 'fw-bold text-warning' : 'text-white' }}"
                                   href="{{ route('menu-makanan.index') }}">
                                    Menu Makanan
                                </a>
                            </li>

                            <li class="nav-item mx-1">
                                <a class="nav-link {{ request()->routeIs('program-diet.*') ? 'fw-bold text-warning' : 'text-white' }}"
                                   href="{{ route('program-diet.index') }}">
                                    Program Diet
                                </a>
                            </li>

                        @else

                            <li class="nav-item mx-1">
                                <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'fw-bold text-warning' : 'text-white' }}"
                                   href="{{ route('user.dashboard') }}">
                                    Dashboard
                                </a>
                            </li>

                            <li class="nav-item mx-1">
                                <a class="nav-link {{ request()->routeIs('profile.*') ? 'fw-bold text-warning' : 'text-white' }}"
                                   href="{{ route('profile.edit') }}">
                                    Profil
                                </a>
                            </li>

                            <li class="nav-item mx-1">
                                <a class="nav-link {{ request()->routeIs('program-saya') ? 'fw-bold text-warning' : 'text-white' }}"
                                   href="{{ route('program-saya') }}">
                                    Program Saya
                                </a>
                            </li>

                            <li class="nav-item mx-1">
                                <a class="nav-link {{ request()->routeIs('progress-diet.*') ? 'fw-bold text-warning' : 'text-white' }}"
                                   href="{{ route('progress-diet.index') }}">
                                    Progress Diet
                                </a>
                            </li>

                        @endif

                    @endauth

                </ul>

                {{-- MENU KANAN --}}
                <ul class="navbar-nav ms-auto">

                    @guest

                        <li class="nav-item">
                            <a class="nav-link text-white"
                               href="{{ route('login') }}">
                                Login
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link text-white"
                               href="{{ route('register') }}">
                                Register
                            </a>
                        </li>

                    @else

                        <li class="nav-item dropdown">

                            <a id="navbarDropdown"
                               class="nav-link dropdown-toggle text-white"
                               href="#"
                               role="button"
                               data-bs-toggle="dropdown">

                                {{ Auth::user()->name }}

                            </a>

                            <div class="dropdown-menu dropdown-menu-end">

                                <a class="dropdown-item"
                                   href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                   document.getElementById('logout-form').submit();">

                                    Logout

                                </a>

                                <form id="logout-form"
                                      action="{{ route('logout') }}"
                                      method="POST"
                                      class="d-none">
                                    @csrf
                                </form>

                            </div>

                        </li>

                    @endguest

                </ul>

            </div>

        </div>

    </nav>

    <main class="py-4">
        @yield('content')
    </main>

</div>

</body>
</html>