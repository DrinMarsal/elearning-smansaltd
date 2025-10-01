<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'E-Learning') }}</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @vite(['resources/css/app.css', 'resources/css/modal.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        /* Efek untuk icon sidebar */
        .nav-icon-active {
            position: relative;
            transform: scale(1.2);
            transition: all 0.3s ease;
        }
        
        .nav-icon-active::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 30px;
            background: white;
            border-radius: 0 4px 4px 0;
            animation: slideIn 0.3s ease;
        }

        /* Efek untuk text sidebar dengan background berubah */
        .nav-text-active {
            position: relative;
            font-weight: 700;
            color: white !important;
            padding: 10px 16px;
            background: #016630 ;
            border-radius: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(21, 128, 61, 0.3);
            display: flex;
            align-items: center;
        }

        .nav-text-active::before {
            content: '';
            position: absolute;
            left: -6px;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 80%;
            /* background: white; */
            border-radius: 4px;
            animation: slideInLeft 0.3s ease;
        }

        /* Style untuk menu non-aktif */
        .nav-text-item {
            padding: 10px 16px;
            display: flex;
            align-items: center;
        }

        /* Efek glow */
        .nav-glow {
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.6);
            animation: pulse 2s infinite;
        }

        /* Efek bottom navbar mobile */
        .bottom-nav-active {
            position: relative;
            transform: translateY(-4px);
        }

        .bottom-nav-active::after {
            content: '';
            position: absolute;
            bottom: -16px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 4px;
            background: white;
            border-radius: 4px 4px 0 0;
            animation: slideUp 0.3s ease;
        }

        .bottom-nav-active i {
            animation: bounce 0.6s ease;
        }

        /* Animasi */
        @keyframes slideIn {
            from {
                width: 0;
                opacity: 0;
            }
            to {
                width: 4px;
                opacity: 1;
            }
        }

        @keyframes slideInLeft {
            from {
                left: -10px;
                opacity: 0;
            }
            to {
                left: -6px;
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                bottom: -20px;
                opacity: 0;
            }
            to {
                bottom: -16px;
                opacity: 1;
            }
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 0 20px rgba(34, 197, 94, 0.4);
            }
            50% {
                box-shadow: 0 0 30px rgba(34, 197, 94, 0.8);
            }
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-8px);
            }
        }

        /* Background gradient untuk active state - dihapus karena sudah ada di nav-text-active */
    </style>

    @stack('css')
</head>
<body class="font-sans bg-gray-100 min-h-screen grid grid-cols-1 md:grid-cols-[auto_1fr]">

    {{-- Sidebar Desktop Fixed --}}
    <aside class="hidden md:flex flex-row m-4 rounded-2xl shadow-lg overflow-hidden w-70"> 
        {{-- Sidebar kiri (ikon) --}}
        <div class="w-16 bg-green-800 text-white flex flex-col items-center py-6 pt-4 space-y-8 rounded-l-2xl">
            <div class="w-10 h-10 rounded-full bg-white text-green-800 flex items-center justify-center {{ request()->routeIs('profile') ? 'nav-glow' : '' }}">
                <i class="fas fa-user"></i>
            </div>
            
            <a href="{{ route('home') }}" class="relative flex items-center justify-center h-8 {{ request()->routeIs('home') ? 'nav-icon-active' : '' }}">
                <i class="fas fa-home text-xl transition-transform hover:scale-110"></i>
            </a>
            
            <a href="{{ route('kelas') }}" class="relative flex items-center justify-center h-8 {{ request()->routeIs('kelas') ? 'nav-icon-active' : '' }}">
                <i class="fas fa-image text-xl transition-transform hover:scale-110"></i>
            </a>
            
            <a href="#" class="relative flex items-center justify-center h-8 {{ request()->routeIs('library') ? 'nav-icon-active' : '' }}">
                <i class="fas fa-file-alt text-xl transition-transform hover:scale-110"></i>
            </a>
            
            <a href="#" class="relative flex items-center justify-center h-8 {{ request()->routeIs('ujian') ? 'nav-icon-active' : '' }}">
                <i class="fas fa-calendar-check text-xl transition-transform hover:scale-110"></i>
            </a>
        </div>

        {{-- Sidebar kanan (label) --}}
        <div class="flex-1 bg-green-200 text-black flex flex-col justify-between p-6 pl-2 rounded-r-2xl">
            <div>
                <h2 class="font-semibold mb-8 pl-4 text-xl">Hi, {{ Auth::user()->name }} </h2>
                <nav class="flex flex-col space-y-6">
                    <a href="{{ route('home') }}" 
                       class="flex items-center h-10 rounded-lg transition-all {{ request()->routeIs('home') ? 'nav-text-active' : 'hover:bg-white/30 px-4' }}">
                        <span>Home</span>
                    </a>
                    
                    <a href="{{ route('kelas') }}" 
                       class="flex items-center h-10 rounded-lg transition-all {{ request()->routeIs('kelas') ? 'nav-text-active' : 'hover:bg-white/30 px-4' }}">
                        <span>Kelas</span>
                    </a>
                    
                    <a href="#" 
                       class="flex items-center h-10 rounded-lg transition-all {{ request()->routeIs('library') ? 'nav-text-active' : 'hover:bg-white/30 px-4' }}">
                        <span>e-Library</span>
                    </a>
                    
                    <a href="#" 
                       class="flex items-center h-10 rounded-lg transition-all {{ request()->routeIs('ujian') ? 'nav-text-active' : 'hover:bg-white/30 px-4' }}">
                        <span>Ujian</span>
                    </a>
                </nav>
            </div>
            <div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center px-3 py-2 rounded bg-green-500 hover:bg-green-600 transition-all hover:shadow-lg">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span class="ml-3">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Content Scrollable --}}
    <main class="pl-4 pr-6 py-6 overflow-y-auto h-screen">
        {{ $slot }}
    </main>

    {{-- Bottom Navbar Mobile --}}
    <nav class="fixed bottom-0 w-full bg-green-800 text-white flex items-center justify-around py-4 md:hidden shadow-lg">
        <a href="{{ route('home') }}" 
           class="flex flex-col items-center transition-all {{ request()->routeIs('home') ? 'bottom-nav-active' : '' }}">
            <i class="fas fa-home text-lg"></i>
            <span class="text-xs mt-1 {{ request()->routeIs('home') ? 'font-bold' : '' }}">Home</span>
        </a>
        
        <a href="{{ route('kelas') }}" 
           class="flex flex-col items-center transition-all {{ request()->routeIs('kelas') ? 'bottom-nav-active' : '' }}">
            <i class="fas fa-chalkboard text-lg"></i>
            <span class="text-xs mt-1 {{ request()->routeIs('kelas') ? 'font-bold' : '' }}">Kelas</span>
        </a>
        
        <a href="#" 
           class="flex flex-col items-center transition-all {{ request()->routeIs('bank-soal') ? 'bottom-nav-active' : '' }}">
            <i class="fa-solid fa-question text-lg"></i>
            <span class="text-xs mt-1 {{ request()->routeIs('bank-soal') ? 'font-bold' : '' }}">Bank Soal</span>
        </a>
        
        <a href="#" 
           class="flex flex-col items-center transition-all {{ request()->routeIs('ujian') ? 'bottom-nav-active' : '' }}">
            <i class="fa-solid fa-book text-lg"></i>
            <span class="text-xs mt-1 {{ request()->routeIs('ujian') ? 'font-bold' : '' }}">Ujian</span>
        </a>
        
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex flex-col items-center transition-all hover:scale-110">
                <i class="fas fa-sign-out-alt text-lg"></i>
                <span class="text-xs mt-1">Logout</span>
            </button>
        </form>
    </nav>

    @livewireScripts
    <script src="{{asset('js/alert.js')}}"></script>
</body>
</html>