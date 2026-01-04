<x-app-layout>
    <div class="p-6 space-y-6 fade-in">
        <!-- Profile Header -->
        <div class="flex flex-col items-center py-4">
            <div class="w-24 h-24 rounded-full bg-primary/10 border-4 border-white shadow-xl mb-4 overflow-hidden flex items-center justify-center">
                <i class="ph ph-user text-4xl text-primary"></i>
            </div>
            <h2 class="text-xl font-bold text-slate-900">{{ auth()->user()->name }}</h2>
            <span class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-bold mt-2 capitalize">
                {{ auth()->user()->role }}
            </span>
            <p class="text-sm text-slate-500 mt-1">{{ auth()->user()->email }}</p>
        </div>

        <!-- Profile Information Form -->
        <div class="bg-slate-50 p-6 rounded-3xl">
            <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-4">Informasi Profil</h3>
            
            <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('patch')

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama</label>
                    <input 
                        type="text" 
                        name="name"
                        value="{{ old('name', auth()->user()->name) }}"
                        class="w-full p-4 bg-white rounded-2xl border border-slate-200 focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm font-medium"
                        required
                    >
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Email</label>
                    <input 
                        type="email" 
                        name="email"
                        value="{{ old('email', auth()->user()->email) }}"
                        class="w-full p-4 bg-white rounded-2xl border border-slate-200 focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm font-medium"
                        required
                    >
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <button type="submit" class="w-full py-3 bg-primary text-white rounded-xl font-bold shadow-lg shadow-primary/30 active:scale-95 transition-transform">
                    Simpan Perubahan
                </button>
            </form>
        </div>

        <!-- Update Password Form -->
        <div class="bg-slate-50 p-6 rounded-3xl">
            <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-4">Ubah Kata Sandi</h3>
            
            <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('put')

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Kata Sandi Saat Ini</label>
                    <input 
                        type="password" 
                        name="current_password"
                        class="w-full p-4 bg-white rounded-2xl border border-slate-200 focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm font-medium"
                        autocomplete="current-password"
                    >
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Kata Sandi Baru</label>
                    <input 
                        type="password" 
                        name="password"
                        class="w-full p-4 bg-white rounded-2xl border border-slate-200 focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm font-medium"
                        autocomplete="new-password"
                    >
                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Konfirmasi Kata Sandi</label>
                    <input 
                        type="password" 
                        name="password_confirmation"
                        class="w-full p-4 bg-white rounded-2xl border border-slate-200 focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm font-medium"
                        autocomplete="new-password"
                    >
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                </div>

                <button type="submit" class="w-full py-3 bg-primary text-white rounded-xl font-bold shadow-lg shadow-primary/30 active:scale-95 transition-transform">
                    Ubah Kata Sandi
                </button>
            </form>
        </div>

        <!-- Logout -->
        <div class="pb-8">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full py-3 border border-red-500 text-red-500 rounded-xl font-bold hover:bg-red-500 hover:text-white transition-colors flex items-center justify-center gap-2">
                    <i class="ph ph-sign-out"></i>
                    Keluar
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
