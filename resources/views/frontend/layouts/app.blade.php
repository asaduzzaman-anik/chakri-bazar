<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'ChakriBazar')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-900">
    {{-- Navbar --}}
    @include('frontend.layouts.partials.navbar')

    {{-- Main Content --}}
    @yield('content')

    {{-- Footer --}}
    @include('frontend.layouts.partials.footer')

    @include('frontend.partials.login-required-modal')
</body>

</html>
