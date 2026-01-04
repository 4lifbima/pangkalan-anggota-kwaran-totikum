<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="w-full space-y-4">
        @csrf

        <!-- Email Address -->
        <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="ph ph-user text-slate-400 group-focus-within:text-primary transition-colors"></i>
            </div>
            <input 
                id="email" 
                type="email" 
                name="email" 
                value="{{ old('email') }}"
                class="w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all placeholder-slate-400 font-medium" 
                placeholder="NTA / Email"
                required 
                autofocus 
                autocomplete="username"
            >
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-left" />
        </div>
        
        <!-- Password -->
        <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="ph ph-lock-key text-slate-400 group-focus-within:text-primary transition-colors"></i>
            </div>
            <input 
                id="password" 
                type="password" 
                name="password"
                class="w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all placeholder-slate-400 font-medium" 
                placeholder="Kata Sandi"
                required 
                autocomplete="current-password"
            >
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-left" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-primary shadow-sm focus:ring-primary/50" name="remember">
                <span class="ms-2 text-sm text-slate-500 font-medium">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-primary font-semibold hover:text-primary-light transition-colors" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <button type="submit" class="w-full py-4 bg-primary text-white rounded-2xl font-bold shadow-lg shadow-primary/30 active:scale-95 transition-transform flex items-center justify-center gap-2 mt-4">
            <span>Masuk Sekarang</span>
            <i class="ph ph-arrow-right font-bold"></i>
        </button>
    </form>
</x-guest-layout>
