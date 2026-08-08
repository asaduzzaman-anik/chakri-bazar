<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <title>
        @yield('title', 'Dashboard - ChakriBazar')
    </title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-900 antialiased">

    @include('frontend.partials.flash-toast')

    {{-- Main Backend Wrapper --}}
    <div class="min-h-screen">

        @yield('content')

    </div>

    @auth
        @include('backend.partials.notification-drawer')
    @endauth

    @include('backend.partials.delete-modal')

</body>

</html>
