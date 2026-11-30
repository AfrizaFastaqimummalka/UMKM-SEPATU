<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-md">
            <!-- Logo & Branding -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 rounded-2xl bg-amber-500 flex items-center justify-center mx-auto mb-4 shadow-2xl shadow-amber-500/30">
                    <svg class="w-9 h-9 text-black" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19.5 8.5h-1V7a3 3 0 00-3-3H8a3 3 0 00-3 3v1.5H3.5A1.5 1.5 0 002 10v2a1.5 1.5 0 001.5 1.5H5v1a3 3 0 003 3h8a3 3 0 003-3v-1h1.5A1.5 1.5 0 0022 12v-2a1.5 1.5 0 00-1.5-1.5z"/>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-slate-100" style="background: linear-gradient(90deg, #f59e0b, #fbbf24); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">ShoeMaster</h1>
                <p class="text-slate-500 text-sm mt-1">Point of Sale — Sistem Kasir Toko Sepatu</p>
            </div>

            <!-- Card Login -->
            <div style="background: rgba(30,41,59,0.8); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.05); border-radius: 20px; padding: 32px;">
                <h2 class="text-xl font-bold text-slate-100 mb-6">Masuk ke Sistem</h2>

                @if ($errors->any())
                <div class="mb-4 px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
                    @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
                </div>
                @endif

                @session('status')
                    <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm">{{ $value }}</div>
                @endsession

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email">Email atau username</label>
                        <input id="email" name="email" type="text" class="input-auth" value="{{ old('email') }}"
                               required autofocus autocomplete="username" placeholder="admin">
                    </div>

                    <div>
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" class="input-auth"
                               required placeholder="••••••••">
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input id="remember_me" name="remember" type="checkbox"
                                   class="w-4 h-4 rounded border-slate-600 bg-slate-800 text-amber-500">
                            <span class="text-sm text-slate-400">Ingat saya</span>
                        </label>
                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs text-amber-400 hover:text-amber-300 transition-colors">Lupa password?</a>
                        @endif
                    </div>

                    <button type="submit" class="btn-login">Masuk →</button>
                </form>
            </div>

            <!-- Footer -->
            <p class="text-center text-xs text-slate-600 mt-6">
                &copy; {{ date('Y') }} ShoeMaster POS. All rights reserved.
            </p>
        </div>
    </div>
</x-guest-layout>
