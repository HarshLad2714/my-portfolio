<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $profile->title }} — {{ $profile->name }}. Laravel, PHP, team leadership, Surat.">
    <title>@yield('title', $profile->name) — {{ config('module.common.portfolio') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|syne:600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-paper font-sans text-ink antialiased">
    @include('partials.nav')
    <div class="noise mesh-bg relative z-[2] min-h-screen">
        <div
            class="global-spotlight pointer-events-none absolute inset-0 z-0"
            data-global-spotlight
            aria-hidden="true"
        ></div>
        <div class="relative z-10">
            @yield('content')
        </div>
    </div>
    @include('partials.footer')
</body>
</html>
