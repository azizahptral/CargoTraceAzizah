<nav x-data="{ open: false }" class="bg-white border-b border-matcha-200 sticky top-0 z-50 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                        <div class="w-10 h-10 rounded-xl bg-matcha-500 text-white flex items-center justify-center shadow-md shadow-matcha-500/20 font-black text-xl">
                            CT
                        </div>
                        <div class="flex flex-col">
                            <span class="font-extrabold text-lg text-slate-800 tracking-tight leading-none">Cargo<span class="text-matcha-600">Trace</span></span>
                            <span class="text-[10px] text-matcha-700 font-semibold uppercase tracking-wider">Visibility & Tracking</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-slate-700 hover:text-matcha-700 font-medium">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('shipments.index')" :active="request()->routeIs('shipments.*')" class="text-slate-700 hover:text-matcha-700 font-medium">
                        {{ __('Shipments') }}
                    </x-nav-link>

                    <x-nav-link :href="route('exceptions.index')" :active="request()->routeIs('exceptions.*')" class="text-slate-700 hover:text-matcha-700 font-medium">
                        {{ __('Exceptions') }}
                    </x-nav-link>

                    @if(Auth::user()->isAdmin())
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" class="text-slate-700 hover:text-matcha-700 font-medium">
                            {{ __('Users') }}
                        </x-nav-link>

                        <x-nav-link :href="route('admin.carriers')" :active="request()->routeIs('admin.carriers')" class="text-slate-700 hover:text-matcha-700 font-medium">
                            {{ __('Carriers') }}
                        </x-nav-link>

                        <x-nav-link :href="route('admin.locations')" :active="request()->routeIs('admin.locations')" class="text-slate-700 hover:text-matcha-700 font-medium">
                            {{ __('Locations') }}
                        </x-nav-link>

                        <x-nav-link :href="route('admin.audit-logs')" :active="request()->routeIs('admin.audit-logs')" class="text-slate-700 hover:text-matcha-700 font-medium">
                            {{ __('Audit Logs') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings & Notifications -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-4">
                <!-- In-App Notification Bell -->
                <a href="{{ route('notifications.index') }}" class="relative p-2 rounded-xl text-slate-500 hover:text-matcha-700 hover:bg-matcha-50 transition" title="Notifications">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    @if(Auth::user()->unreadNotifications->count() > 0)
                        <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-rose-500 rounded-full ring-2 ring-white"></span>
                    @endif
                </a>

                <!-- User Role Badge -->
                <div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize 
                        @if(Auth::user()->role === 'admin') bg-purple-100 text-purple-800 border border-purple-200
                        @elseif(Auth::user()->role === 'operator') bg-blue-100 text-blue-800 border border-blue-200
                        @else bg-matcha-100 text-matcha-800 border border-matcha-300 @endif">
                        {{ Auth::user()->role }}
                    </span>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-matcha-200 text-sm leading-4 font-medium rounded-lg text-slate-700 bg-matcha-50/50 hover:bg-matcha-100 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4 text-matcha-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('notifications.index')">
                            {{ __('Notifications') }} ({{ Auth::user()->unreadNotifications->count() }})
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-matcha-200">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('shipments.index')" :active="request()->routeIs('shipments.*')">
                {{ __('Shipments') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('exceptions.index')" :active="request()->routeIs('exceptions.*')">
                {{ __('Exceptions') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('notifications.index')" :active="request()->routeIs('notifications.*')">
                {{ __('Notifications') }} ({{ Auth::user()->unreadNotifications->count() }})
            </x-responsive-nav-link>
            @if(Auth::user()->isAdmin())
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    {{ __('Users') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.carriers')" :active="request()->routeIs('admin.carriers')">
                    {{ __('Carriers') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.locations')" :active="request()->routeIs('admin.locations')">
                    {{ __('Locations') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.audit-logs')" :active="request()->routeIs('admin.audit-logs')">
                    {{ __('Audit Logs') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-matcha-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }} (Role: {{ Auth::user()->role }})</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
