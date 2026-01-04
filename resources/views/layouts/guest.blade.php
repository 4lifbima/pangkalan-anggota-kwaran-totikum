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

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background-color: #f2f4f7;
            display: flex;
            justify-content: center;
            height: 100vh;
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

        @media (max-width: 430px) {
            #app-viewport {
                max-width: 100%;
                box-shadow: none;
            }
        }
    </style>
</head>
<body class="font-sans antialiased text-slate-800">
    <div id="app-viewport">
        <div class="flex flex-col h-full p-8 justify-center bg-white z-50">
            <div class="flex-1 flex flex-col justify-center items-center text-center fade-in">
                <!-- Logo -->
                <div class="w-20 h-20 bg-primary/10 rounded-3xl flex items-center justify-center mb-6 text-primary shadow-glow">
                    <i class="ph ph-flower-lotus text-4xl"></i>
                </div>
                <h2 class="text-sm font-bold tracking-widest text-primary uppercase mb-2">Data Anggota Pramuka</h2>
                <h1 class="text-3xl font-extrabold text-slate-900 mb-2">Kwarran Totikum</h1>
                <p class="text-slate-400 text-sm mb-10 leading-relaxed">Kelola pangkalan data anggota dengan mudah, cepat, dan modern.</p>

                {{ $slot }}
            </div>
            <div class="py-4 text-center">
                <p class="text-xs text-slate-400">© {{ date('Y') }} Kwartir Ranting Totikum</p>
            </div>
        </div>
    </div>
</body>
</html>
