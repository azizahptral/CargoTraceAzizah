<!-- Desktop Sidebar (Fixed Left) -->
<aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 bg-white border-r border-matcha-200 z-50">
    <!-- Brand / Logo Area -->
    <div class="h-20 flex items-center px-5 border-b border-matcha-100">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
            <img src="{{ asset('images/logo.png') }}" alt="CargoTrace Logo" class="h-10 w-auto object-contain">
            <div class="flex flex-col">
                <span class="font-extrabold text-base text-slate-800 tracking-tight leading-tight">Cargo<span class="text-matcha-600">Trace</span></span>
                <span class="text-[9px] text-matcha-700 font-bold uppercase tracking-wider">Visibility & Tracking</span>
            </div>
        </a>
    </div>

    <!-- Navigation Menu Items -->
    <div class="flex-1 overflow-y-auto py-6 px-4 space-y-6">
        <!-- Main Navigation Section -->
        <div>
            <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Main Menu</p>
            <div class="space-y-1">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold transition
                   {{ request()->routeIs('dashboard') ? 'bg-matcha-100 text-matcha-900 border border-matcha-300 shadow-sm' : 'text-slate-600 hover:bg-matcha-50 hover:text-matcha-800' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-matcha-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>

                <!-- Shipments -->
                <a href="{{ route('shipments.index') }}" 
                   class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold transition
                   {{ request()->routeIs('shipments.*') ? 'bg-matcha-100 text-matcha-900 border border-matcha-300 shadow-sm' : 'text-slate-600 hover:bg-matcha-50 hover:text-matcha-800' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('shipments.*') ? 'text-matcha-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    Shipments
                </a>

                <!-- Exceptions -->
                <a href="{{ route('exceptions.index') }}" 
                   class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold transition
                   {{ request()->routeIs('exceptions.*') ? 'bg-matcha-100 text-matcha-900 border border-matcha-300 shadow-sm' : 'text-slate-600 hover:bg-matcha-50 hover:text-matcha-800' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('exceptions.*') ? 'text-matcha-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    Exceptions
                </a>

                <!-- Currency Tools (New Feature from revisi.txt) -->
                <a href="{{ route('currency.index') }}" 
                   class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold transition
                   {{ request()->routeIs('currency.*') ? 'bg-matcha-100 text-matcha-900 border border-matcha-300 shadow-sm' : 'text-slate-600 hover:bg-matcha-50 hover:text-matcha-800' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('currency.*') ? 'text-matcha-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Currency Tools
                </a>

                <!-- Notifications -->
                <a href="{{ route('notifications.index') }}" 
                   class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition
                   {{ request()->routeIs('notifications.*') ? 'bg-matcha-100 text-matcha-900 border border-matcha-300 shadow-sm' : 'text-slate-600 hover:bg-matcha-50 hover:text-matcha-800' }}">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('notifications.*') ? 'text-matcha-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        Notifications
                    </div>
                    @if(Auth::user()->unreadNotifications->count() > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white">
                            {{ Auth::user()->unreadNotifications->count() }}
                        </span>
                    @endif
                </a>

                <!-- Public Tracking Link -->
                <a href="{{ route('public.track') }}" target="_blank"
                   class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-matcha-50 hover:text-matcha-800 transition">
                    <svg class="w-5 h-5 mr-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    Public Tracking Portal
                </a>
            </div>
        </div>

        <!-- Administrator Controls (Only for Admin) -->
        @if(Auth::user()->isAdmin())
            <div>
                <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Administration</p>
                <div class="space-y-1">
                    <!-- Users -->
                    <a href="{{ route('admin.users.index') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold transition
                       {{ request()->routeIs('admin.users.*') ? 'bg-matcha-100 text-matcha-900 border border-matcha-300 shadow-sm' : 'text-slate-600 hover:bg-matcha-50 hover:text-matcha-800' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.users.*') ? 'text-matcha-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        Users & Roles
                    </a>

                    <!-- Carriers -->
                    <a href="{{ route('admin.carriers') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold transition
                       {{ request()->routeIs('admin.carriers') ? 'bg-matcha-100 text-matcha-900 border border-matcha-300 shadow-sm' : 'text-slate-600 hover:bg-matcha-50 hover:text-matcha-800' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.carriers') ? 'text-matcha-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        Carriers
                    </a>

                    <!-- Locations -->
                    <a href="{{ route('admin.locations') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold transition
                       {{ request()->routeIs('admin.locations') ? 'bg-matcha-100 text-matcha-900 border border-matcha-300 shadow-sm' : 'text-slate-600 hover:bg-matcha-50 hover:text-matcha-800' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.locations') ? 'text-matcha-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Ports & Locations
                    </a>

                    <!-- Audit Logs -->
                    <a href="{{ route('admin.audit-logs') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold transition
                       {{ request()->routeIs('admin.audit-logs') ? 'bg-matcha-100 text-matcha-900 border border-matcha-300 shadow-sm' : 'text-slate-600 hover:bg-matcha-50 hover:text-matcha-800' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.audit-logs') ? 'text-matcha-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        Audit Logs
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- User Profile & Session Footprint in Sidebar -->
    <div class="p-4 border-t border-matcha-100 bg-matcha-50/40">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3 overflow-hidden">
                <div class="w-9 h-9 rounded-xl bg-matcha-200 text-matcha-900 font-extrabold flex items-center justify-center shrink-0 text-xs">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div class="truncate">
                    <p class="text-xs font-bold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                    <span class="inline-block px-2 py-0.5 rounded text-[9px] font-extrabold uppercase tracking-wide
                        @if(Auth::user()->role === 'admin') bg-purple-100 text-purple-800
                        @elseif(Auth::user()->role === 'operator') bg-blue-100 text-blue-800
                        @else bg-matcha-200 text-matcha-900 @endif">
                        {{ Auth::user()->role }}
                    </span>
                </div>
            </div>

            <!-- Profile / Logout Action -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Logout" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- Mobile Navigation Bar (Visible on < 1024px screens) -->
<div x-data="{ mobileOpen: false }" class="lg:hidden bg-white border-b border-matcha-200 sticky top-0 z-40">
    <div class="flex items-center justify-between px-4 h-16">
        <div class="flex items-center space-x-2">
            <img src="{{ asset('images/logo.png') }}" alt="CargoTrace Logo" class="h-8 w-auto object-contain">
            <span class="font-extrabold text-slate-900">Cargo<span class="text-matcha-600">Trace</span></span>
        </div>

        <div class="flex items-center space-x-2">
            <a href="{{ route('notifications.index') }}" class="p-2 text-slate-500 hover:text-matcha-700 relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                @if(Auth::user()->unreadNotifications->count() > 0)
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full"></span>
                @endif
            </a>

            <button @click="mobileOpen = !mobileOpen" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </div>
    </div>

    <!-- Mobile Drawer -->
    <div x-show="mobileOpen" class="border-t border-matcha-200 px-4 py-3 space-y-1 bg-white">
        <div class="px-3 py-2 border-b border-slate-100 mb-2 flex items-center justify-between">
            <span class="text-xs font-bold text-slate-800">{{ Auth::user()->name }}</span>
            <span class="text-[10px] px-2 py-0.5 rounded font-extrabold uppercase bg-matcha-100 text-matcha-900">{{ Auth::user()->role }}</span>
        </div>
        <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-matcha-50">Dashboard</a>
        <a href="{{ route('shipments.index') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-matcha-50">Shipments</a>
        <a href="{{ route('exceptions.index') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-matcha-50">Exceptions</a>
        <a href="{{ route('currency.index') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-matcha-50">Currency Tools</a>
        <a href="{{ route('notifications.index') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-matcha-50">Notifications</a>
        <a href="{{ route('public.track') }}" target="_blank" class="block px-3 py-2 rounded-lg text-xs font-semibold text-matcha-700 hover:bg-matcha-50">Public Tracking Portal</a>
        @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-matcha-50">Users & Roles</a>
            <a href="{{ route('admin.carriers') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-matcha-50">Carriers</a>
            <a href="{{ route('admin.locations') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-matcha-50">Locations</a>
            <a href="{{ route('admin.audit-logs') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-matcha-50">Audit Logs</a>
        @endif
        <div class="border-t border-slate-100 pt-2 mt-2">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 rounded-lg">Log Out</button>
            </form>
        </div>
    </div>
</div>
