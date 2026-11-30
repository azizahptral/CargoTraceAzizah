<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CargoTrace') }} - @yield('title', 'Global Shipment Visibility')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Leaflet Map CSS -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
        
        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <!-- Tailwind CSS (CDN to guarantee custom classes render without manual node compile) -->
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
            .matcha-gradient {
                background: linear-gradient(135deg, #467d3e 0%, #7eb675 100%);
            }
            .badge-matcha {
                background-color: #e5f0e3;
                color: #274225;
                border: 1px solid #cce2c9;
            }
            .border-matcha {
                border-color: #a7cea1;
            }
        </style>
        @stack('styles')
    </head>
    <body class="h-full bg-[#f8faf8] text-slate-800 antialiased flex flex-col">
        
        <!-- Sidebar Navigation Component (Desktop & Mobile Drawer) -->
        @include('layouts.sidebar')

        <!-- Main Wrapper (Shifted right by 16rem/w-64 on desktop) -->
        <div class="lg:pl-64 flex flex-col flex-1 min-h-screen">
            
            <!-- Top App Bar / Breadcrumb / Actions -->
            <header class="bg-white/80 backdrop-blur-md border-b border-matcha-200 sticky top-0 z-30 shadow-xs">
                <div class="max-w-7xl mx-auto py-3.5 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                    <div class="w-full">
                        @if(View::hasSection('header'))
                            @yield('header')
                        @elseif(isset($header))
                            {{ $header }}
                        @else
                            <h1 class="text-xl font-bold text-slate-800">CargoTrace Visibility</h1>
                        @endif
                    </div>
                </div>
            </header>

            <!-- Flash Session Alerts -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
                @if (session('success'))
                    <div class="p-4 mb-4 text-sm text-matcha-900 bg-matcha-100 rounded-xl border border-matcha-300 flex items-center justify-between shadow-sm">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-matcha-700" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-matcha-700 hover:text-matcha-900 font-bold">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="p-4 mb-4 text-sm text-red-800 bg-red-100 rounded-xl border border-red-300 flex items-center justify-between shadow-sm">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900 font-bold">&times;</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="p-4 mb-4 text-sm text-red-800 bg-red-50 rounded-xl border border-red-200 shadow-sm">
                        <p class="font-semibold mb-1">Please correct the following errors:</p>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Page Content -->
            <main class="flex-1 pb-16">
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </main>

            <!-- Bottom Footer -->
            <footer class="bg-white border-t border-matcha-200 py-6 text-center text-xs text-slate-500">
                <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
                    <div class="flex items-center space-x-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-matcha-500"></div>
                        <span class="font-bold text-slate-700">CargoTrace Enterprise</span>
                        <span>&bull; UAS Web Programming 2</span>
                    </div>
                    <div>
                        Matcha Palette UI &bull; Laravel 12 & MySQL
                    </div>
                </div>
            </footer>
        </div>

        <!-- Leaflet JS -->
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        @stack('scripts')
    </body>
</html>
