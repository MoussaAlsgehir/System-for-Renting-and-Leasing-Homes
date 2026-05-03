<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <title> home @yield('title')</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

</head>

<body class="flex">


    <aside
        class="fixed flex flex-col justify-between w-1/6 bg-linear-to-r from-indigo-900 via-blue-600 to-blue-500 min-h-screen text-white text-xl tracking-widest">
        <ul class="flex flex-col gap-3 p-4">
            <li
                class="w-full hover:bg-white/20 py-2 rounded-xl translate-x-0 hover:translate-x-1 transition-all duration-300 flex items-center justify-start gap-3 px-6">
                <i class="fa-solid fa-chart-line"></i>
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            </li>

        </ul>
        <form method="POST" action="{{ route('admin.logout') }}" class="m-10">
            @csrf
            <button type="submit"
                class="hover:bg-white/20 py-2 rounded-xl translate-x-0 hover:translate-x-1 transition-all duration-300 flex items-center gap-3 px-6 w-full cursor-pointer">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </button>
        </form>

    </aside>
    <main
        class="ml-[calc(100%/6)] w-5/6 bg-gradient-to-r from-blue-400 via-blue-300 to-blue-700 text-black min-h-screen max-h-screen p-10 overflow-auto">
        @yield('content')
    </main>

</body>


</html>
