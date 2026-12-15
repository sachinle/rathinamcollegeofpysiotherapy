<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Rathinam College of Physiotherapy, Coimbatore') | RCP</title>
    <meta name="description" content="@yield('description', 'Rathinam College of Physiotherapy (RCP), Coimbatore offers the Bachelor of Physiotherapy (B.P.T) programme with hi-tech labs, smart classes and extensive clinical training.')">
    <meta name="theme-color" content="#007CCF">
    <link rel="icon" href="{{ asset('images/rcp-favicon.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/rcp.css') }}?v={{ filemtime(public_path('css/rcp.css')) }}">
</head>
<body class="@yield('body-class')">
    <a class="skip-link" href="#main">Skip to main content</a>

    @include('partials.header')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.widget')

    <script src="{{ asset('js/rcp.js') }}?v={{ filemtime(public_path('js/rcp.js')) }}" defer></script>
</body>
</html>
