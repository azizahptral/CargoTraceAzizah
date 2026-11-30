<x-guest-layout>
    <div class="bg-white rounded-3xl border border-matcha-200 shadow-xl shadow-matcha-900/5 p-8 sm:p-10 space-y-6">
        <!-- Logo & Title Header -->
        <div class="text-center space-y-3">
            <div class="inline-flex justify-center items-center">
                <img src="{{ asset('images/logo.png') }}" alt="CargoTrace Logo" class="h-20 w-auto object-contain drop-shadow-sm">
            </div>
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Sign in to CargoTrace</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-sm mx-auto">Enter your credentials to access the Southeast Asian maritime control tower</p>
            </div>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email Address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                    </div>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="name@cargotrace.com"
                           class="w-full text-xs sm:text-sm rounded-xl pl-10 pr-4 py-3 border border-slate-300 focus:border-matcha-500 focus:ring-2 focus:ring-matcha-500/20 transition outline-none">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-bold text-slate-700">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-[11px] font-semibold text-matcha-700 hover:text-matcha-800 hover:underline">
                            Forgot password?
                        </a>
                    @endif
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full text-xs sm:text-sm rounded-xl pl-10 pr-4 py-3 border border-slate-300 focus:border-matcha-500 focus:ring-2 focus:ring-matcha-500/20 transition outline-none">
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between pt-1">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-matcha-600 focus:ring-matcha-500">
                    <span class="ms-2.5 text-xs text-slate-600 font-medium">Keep me signed in</span>
                </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3.5 px-4 bg-matcha-600 hover:bg-matcha-700 active:bg-matcha-800 text-white font-bold text-sm rounded-xl shadow-md shadow-matcha-600/30 transition flex items-center justify-center space-x-2">
                    <span>Sign In to Control Tower</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </div>
        </form>

        <!-- Quick Demo Fill Helpers for Convenience -->
        <div class="pt-4 border-t border-matcha-100 space-y-2.5">
            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block text-center">Quick Demo Login</span>
            <div class="grid grid-cols-3 gap-2.5 text-xs">
                <button type="button" onclick="fillDemo('admin@cargotrace.com')" class="py-2.5 px-3 rounded-xl bg-purple-50 hover:bg-purple-100 text-purple-800 font-bold text-center border border-purple-200 transition">
                    Admin
                </button>
                <button type="button" onclick="fillDemo('operator@cargotrace.com')" class="py-2.5 px-3 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-800 font-bold text-center border border-blue-200 transition">
                    Operator
                </button>
                <button type="button" onclick="fillDemo('customer@cargotrace.com')" class="py-2.5 px-3 rounded-xl bg-matcha-100 hover:bg-matcha-200 text-matcha-900 font-bold text-center border border-matcha-300 transition">
                    Customer
                </button>
            </div>
        </div>
    </div>

    <script>
        function fillDemo(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password123';
        }
    </script>
</x-guest-layout>
