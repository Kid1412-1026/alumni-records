<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Alumni Records Management System</title>

    <link rel="icon" href="{{ asset('alumniicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="{{ asset('alumniicon.ico') }}" type="image/x-icon">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/alerts.js'])

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
</head>

<body
    class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] flex flex-col items-center justify-center min-h-screen p-6">

    <div class="text-center mb-6">
        <h1 class="text-2xl font-semibold tracking-tight">
            Welcome to Alumni Records Management System
        </h1>
    </div>

    @if (Route::has('login'))
        <nav class="flex items-center justify-center gap-4">
            @auth
                <a href="{{ url('/dashboard') }}"
                    class="inline-block px-5 py-2 rounded-sm text-sm border dark:text-[#EDEDEC] text-[#1b1b18] border-[#19140035] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:hover:border-[#62605b]">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="inline-block px-5 py-2 rounded-sm text-sm border border-transparent hover:border-[#19140035] dark:text-[#EDEDEC] text-[#1b1b18] dark:hover:border-[#3E3E3A]">
                    Log in
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                        class="inline-block px-5 py-2 rounded-sm text-sm border dark:text-[#EDEDEC] text-[#1b1b18] border-[#19140035] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:hover:border-[#62605b]">
                        Register
                    </a>
                @endif
            @endauth
        </nav>
    @endif
</body>

</html>
