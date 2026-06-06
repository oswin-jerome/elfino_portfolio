<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Elfino') — Faith, Grace & Gentle Living</title>
    <meta name="description" content="@yield('meta_description', 'Welcome to Elfino\'s corner of the internet — blogs on faith, miracles, sermons, and sweet everyday joy.')">

    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('og_title', trim($__env->yieldContent('title').' — Elfino'))">
    <meta property="og:description" content="@yield('og_description', trim($__env->yieldContent('meta_description')))">
    <meta property="og:url" content="{{ url()->current() }}">
    @stack('meta')

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:500,600,700|nunito:400,500,600,700" rel="stylesheet">

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">

    @vite(['resources/css/site.css'])
</head>
<body class="min-h-screen bg-[radial-gradient(circle_at_top,_#fff5f8_0%,_#fffbf7_45%,_#f3eef8_100%)]">
    @include('site.partials.header')

    <main>
        @yield('content')
    </main>

    @include('site.partials.footer')

    <script>
        document.getElementById('mobile-menu-toggle')?.addEventListener('click', function () {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });
    </script>
</body>
</html>
