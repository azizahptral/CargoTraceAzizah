<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CargoTrace') }} - Account Portal</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Tailwind CSS (CDN fallback to ensure all dynamic Matcha & sizing utility classes render immediately) -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Plus Jakarta Sans', 'sans-serif'],
                        },
                        colors: {
                            matcha: {
                                50: '#f4f8f3',
                                100: '#e5f0e3',
                                200: '#cce2c9',
                                300: '#a7cea1',
                                400: '#7eb675',
                                500: '#5c9c52',
                                600: '#467d3e',
                                700: '#386333',
                                800: '#2f4f2c',
                                900: '#274225',
                                950: '#122411',
                            }
                        }
                    }
                }
            }
        </script>

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
        </style>
    </head>
    <body class="h-full bg-[#f8faf8] text-slate-800 antialiased flex flex-col justify-between selection:bg-matcha-200 selection:text-matcha-900">
        <!-- Top Simple Header -->
        <header class="py-5 px-6 border-b border-matcha-100 bg-white/70 backdrop-blur-md">
            <div class="max-w-6xl mx-auto flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center space-x-3">
                    <img src="{{ asset('images/logo.png') }}" alt="CargoTrace Logo" class="h-9 w-auto object-contain">
                    <span class="font-extrabold text-base text-slate-800 tracking-tight">Cargo<span class="text-matcha-600">Trace</span></span>
                </a>

                <a href="{{ route('public.track') }}" class="text-xs font-semibold text-matcha-700 hover:text-matcha-800 hover:underline">
                    Public Tracking Portal &rarr;
                </a>
            </div>
        </header>

        <!-- Center Auth Card -->
        <main class="flex-1 flex items-center justify-center py-8 px-4 sm:px-6 lg:px-8">
            <div class="w-full max-w-lg">
                {{ $slot }}
            </div>
        </main>

        <!-- Footer -->
        <footer class="py-4 text-center text-xs text-slate-400 border-t border-matcha-100 bg-white/50">
            &copy; {{ date('Y') }} CargoTrace &bull; Southeast Asia Shipment Visibility &amp; Tracking Platform
        </footer>
    </body>
</html>
