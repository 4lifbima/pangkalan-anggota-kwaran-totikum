<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Pangkalan Data Pramuka') }} - Kwarran Totikum</title>

    <!-- Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --safe-area-inset-bottom: env(safe-area-inset-bottom, 0px);
        }
        
        body {
            background-color: #f2f4f7;
            display: flex;
            justify-content: center;
            height: 100vh;
            height: 100dvh; /* Dynamic viewport height for mobile browsers */
            overflow: hidden;
        }
        
        #app-viewport {
            width: 100%;
            max-width: 430px;
            background-color: #ffffff;
            height: 100%;
            position: relative;
            box-shadow: 0 0 50px rgba(0,0,0,0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        @media (min-width: 768px) {
            #app-viewport {
                max-width: 430px;
            }
        }
        
        @media (max-width: 430px) {
            #app-viewport {
                max-width: 100%;
                box-shadow: none;
            }
        }
        
        /* Bottom Navigation Safe Area */
        .bottom-nav {
            padding-bottom: calc(12px + var(--safe-area-inset-bottom));
            padding-bottom: calc(12px + env(safe-area-inset-bottom, 0px));
        }
        
        /* Ensure content doesn't get hidden behind nav */
        .content-padding {
            padding-bottom: calc(100px + env(safe-area-inset-bottom, 0px));
        }
    </style>
</head>
<body class="font-sans antialiased text-slate-800">
    <div id="app-viewport">
        <!-- HEADER -->
        <header class="pt-5 pb-4 px-6 bg-white sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-slate-50 shrink-0">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Selamat Datang</p>
                    <h1 class="text-xl font-bold text-slate-900">{{ auth()->user()->name }}</h1>
                </div>
                <div class="flex items-center gap-2">
                    <button class="w-10 h-10 rounded-full bg-slate-50 border border-slate-100 flex items-center justify-center relative hover:bg-slate-100 transition-colors" onclick="alert('Belum ada notifikasi baru')">
                        <i class="ph ph-bell text-xl text-slate-600"></i>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
                    </button>
                </div>
            </div>
        </header>

        <!-- SCROLLABLE CONTENT AREA -->
        <main id="content-area" class="flex-1 overflow-y-auto no-scrollbar content-padding bg-white relative">
            {{ $slot }}
        </main>

        <!-- NAVIGATION BAR -->
        <nav class="bottom-nav fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-[430px] bg-white border-t border-slate-100 px-4 sm:px-6 pt-3 flex justify-around items-center z-40 rounded-t-3xl shadow-[0_-5px_20px_rgba(0,0,0,0.05)]">
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active text-primary' : 'text-slate-400 hover:text-primary' }} flex flex-col items-center gap-0.5 transition-colors py-1 px-2 min-w-[48px]">
                <i class="ph {{ request()->routeIs('dashboard') ? 'ph-fill' : '' }} ph-house text-xl sm:text-2xl"></i>
                <span class="text-[9px] sm:text-[10px] font-bold">Beranda</span>
            </a>
            <a href="{{ route('members.index') }}" class="nav-item {{ request()->routeIs('members.*') && !request()->routeIs('members.create') ? 'active text-primary' : 'text-slate-400 hover:text-primary' }} flex flex-col items-center gap-0.5 transition-colors py-1 px-2 min-w-[48px]">
                <i class="ph {{ request()->routeIs('members.*') && !request()->routeIs('members.create') ? 'ph-fill' : '' }} ph-users text-xl sm:text-2xl"></i>
                <span class="text-[9px] sm:text-[10px] font-bold">Anggota</span>
            </a>
            
            <!-- Floating Action Button -->
            <a href="{{ route('members.create') }}" class="-mt-8 sm:-mt-10 bg-primary text-white w-12 h-12 sm:w-14 sm:h-14 rounded-full shadow-lg shadow-primary/40 flex items-center justify-center transform hover:scale-105 active:scale-95 transition-transform border-4 border-white shrink-0">
                <i class="ph ph-plus text-xl sm:text-2xl font-bold"></i>
            </a>

            <a href="{{ route('stats') }}" class="nav-item {{ request()->routeIs('stats') ? 'active text-primary' : 'text-slate-400 hover:text-primary' }} flex flex-col items-center gap-0.5 transition-colors py-1 px-2 min-w-[48px]">
                <i class="ph {{ request()->routeIs('stats') ? 'ph-fill' : '' }} ph-chart-pie-slice text-xl sm:text-2xl"></i>
                <span class="text-[9px] sm:text-[10px] font-bold">Data</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'active text-primary' : 'text-slate-400 hover:text-primary' }} flex flex-col items-center gap-0.5 transition-colors py-1 px-2 min-w-[48px]">
                <i class="ph {{ request()->routeIs('profile.*') ? 'ph-fill' : '' }} ph-user-circle text-xl sm:text-2xl"></i>
                <span class="text-[9px] sm:text-[10px] font-bold">Akun</span>
            </a>
        </nav>
    </div>

    @stack('scripts')
</body>
</html>
