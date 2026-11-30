<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CargoTrace - Southeast Asia Regional Shipment Visibility</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAF8] text-slate-800 min-h-full flex flex-col justify-between selection:bg-matcha-200 selection:text-matcha-900">
    <!-- Navbar -->
    <header class="border-b border-matcha-200/80 bg-white/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-11 h-11 rounded-2xl bg-matcha-600 text-white flex items-center justify-center font-black text-xl shadow-md shadow-matcha-600/30">
                    CT
                </div>
                <div>
                    <h1 class="text-xl font-extrabold text-slate-900 tracking-tight leading-none">Cargo<span class="text-matcha-600">Trace</span></h1>
                    <span class="text-[11px] font-semibold text-matcha-700 tracking-wider uppercase">Southeast Asia Visibility & Tracking</span>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl bg-matcha-600 hover:bg-matcha-700 text-white text-sm font-bold shadow-md shadow-matcha-600/20 transition">
                        Open Dashboard &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-matcha-700 transition">
                        Log in
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-matcha-600 hover:bg-matcha-700 text-white text-sm font-bold shadow-md shadow-matcha-600/20 transition">
                        Get Started
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="flex-1 flex items-center py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-matcha-100/80 border border-matcha-300 text-matcha-900 text-xs font-bold">
                        <span class="w-2 h-2 rounded-full bg-matcha-600 animate-pulse"></span>
                        <span>ASEAN Maritime &amp; Feeder Visibility Control Tower</span>
                    </div>

                    <h2 class="text-4xl sm:text-5xl font-extrabold text-slate-900 leading-[1.15] tracking-tight">
                        End-to-End Tracking Across Southeast Asian Maritime Routes.
                    </h2>

                    <p class="text-base text-slate-600 leading-relaxed max-w-xl">
                        Monitor container lines operating across Indonesia, Singapore, Malaysia, Thailand, and Vietnam in real time. Automate ETA delay calculations, manage customs holds, and inspect chronological milestones on interactive maps.
                    </p>

                    <!-- Public Demo Credentials Box -->
                    <div class="p-5 rounded-2xl bg-white border border-matcha-200 shadow-sm space-y-3">
                        <h4 class="text-xs font-bold text-matcha-800 uppercase tracking-wider">Demo Access Accounts (Ready-to-Test)</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="p-2.5 rounded-xl bg-matcha-50/60 border border-matcha-200">
                                <span class="font-bold text-purple-700 block">Administrator</span>
                                <span class="text-slate-600 text-[11px] block">admin@cargotrace.com</span>
                                <span class="text-slate-400 text-[10px]">Pass: password123</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-matcha-50/60 border border-matcha-200">
                                <span class="font-bold text-blue-700 block">Logistics Operator</span>
                                <span class="text-slate-600 text-[11px] block">operator@cargotrace.com</span>
                                <span class="text-slate-400 text-[10px]">Pass: password123</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-matcha-50/60 border border-matcha-200">
                                <span class="font-bold text-matcha-800 block">Customer Consignee</span>
                                <span class="text-slate-600 text-[11px] block">customer@cargotrace.com</span>
                                <span class="text-slate-400 text-[10px]">Pass: password123</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4 pt-2">
                        <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl bg-matcha-600 hover:bg-matcha-700 text-white font-bold text-sm shadow-lg shadow-matcha-600/30 transition">
                            Sign In to Portal &rarr;
                        </a>
                        <a href="{{ route('shipments.index') }}" class="px-6 py-3 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-sm shadow-sm transition">
                            View ASEAN Routes
                        </a>
                    </div>
                </div>

                <!-- Right Visual Showcase -->
                <div class="relative">
                    <div class="bg-gradient-to-tr from-matcha-200 to-matcha-400 absolute -inset-2 rounded-3xl blur-xl opacity-40"></div>
                    <div class="relative bg-white rounded-2xl border border-matcha-200 shadow-xl p-6 space-y-5">
                        <div class="flex items-center justify-between border-b border-matcha-100 pb-4">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-matcha-700">ASEAN Feeder Route</span>
                                <h3 class="text-lg font-extrabold text-slate-900">CGT-SEA-JKT-PKG-001</h3>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                IN_TRANSIT
                            </span>
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">Route</span>
                                <span class="font-bold text-slate-800">Tanjung Priok &rarr; Port Klang (Westports)</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">Regional Carrier</span>
                                <span class="font-bold text-slate-800">Ocean Network Express (ASEAN)</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">Delay Assessment</span>
                                <span class="font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">MEDIUM (10h Malacca Strait congestion)</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">Destination Weather</span>
                                <span class="font-bold text-matcha-800">Port Klang &bull; Open-Meteo Verified</span>
                            </div>
                        </div>

                        <div class="bg-matcha-50/70 p-4 rounded-xl border border-matcha-200 space-y-2">
                            <span class="text-[10px] uppercase tracking-wider font-bold text-slate-500">Current Checkpoint</span>
                            <p class="text-xs text-slate-700 font-medium">
                                Transiting Malacca Strait towards Port Klang feeder lane (Singapore PSA Feeder Anchorage).
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-matcha-200 bg-white py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <div>
                &copy; {{ date('Y') }} CargoTrace Azizah &bull; Web Programming 2 UAS Final Project
            </div>
            <div class="flex items-center space-x-6">
                <span>Southeast Asia Corridors</span>
                <span>Laravel 12</span>
                <span>Tailwind CSS (Matcha Theme)</span>
                <span>Leaflet.js + OSM</span>
            </div>
        </div>
    </footer>
</body>
</html>
