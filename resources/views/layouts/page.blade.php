<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'Galaxy Traco')</title>
    <meta name="description" content="@yield('description', 'Galaxy Traco - Trusted Solution to Import Goods Overseas')" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('assets/images/logo.png') }}" type="image/png">
    @livewireStyles()
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('jsonLdScript')
</head>
<body class="bg-cover bg-no-repeat bg-center bg-fixed overflow-x-hidden" >
@include('partials.header')

<main>
    @yield('content')
</main>

@include('partials.footer')
@livewireScripts
</body>
</html>
