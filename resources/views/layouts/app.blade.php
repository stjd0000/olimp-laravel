<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Каталог богов Древней Греции — лабораторная работа по Laravel">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Олимп — Боги Древней Греции')</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
    @include('partials.navbar')

    <main class="container py-4 py-md-5 flex-grow-1">
        @include('partials.flash')
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.toast')

    <script src="{{ mix('js/app.js') }}"></script>
</body>
</html>
