<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel Parhan') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-100 flex">

    {{-- Sidebar --}}
    <aside class="w-64 bg-gradient-to-br from-green-500 to-emerald-700 text-white min-h-screen shadow-2xl shadow-green-900/50 fixed overflow-y-auto transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out z-50" id="sidebar">
        <div class="flex items-center gap-3 p-6 text-2xl font-extrabold border-b border-emerald-600">
            <i class="fas fa-cubes text-lime-200 animate-pulse"></i>
            <span>{{ config('app.name', 'Laravel Parhan') }}</span>
        </div>

        <nav class="mt-8 flex flex-col space-y-3 px-4">
            <a href="{{ url('/') }}" class="group flex items-center gap-4 p-3 rounded-xl hover:bg-emerald-600 hover:scale-[1.03] transition-all duration-300 ease-in-out">
                <i class="fas fa-home text-lime-200 group-hover:animate-bounce-fast"></i>
                <span class="font-medium">Home</span>
            </a>
            <a href="{{ route('dashboard') }}" class="group flex items-center gap-4 p-3 rounded-xl hover:bg-emerald-600 hover:scale-[1.03] transition-all duration-300 ease-in-out">
                <i class="fas fa-tachometer-alt text-lime-200 group-hover:animate-spin-slow"></i>
                <span class="font-medium">Dashboard</span>
            </a>
            <a href="{{ route('categories.index') }}" class="group flex items-center gap-4 p-3 rounded-xl hover:bg-emerald-600 hover:scale-[1.03] transition-all duration-300 ease-in-out">
                <i class="fas fa-tags text-lime-200 group-hover:animate-wiggle"></i>
                <span class="font-medium">Kategori</span>
            </a>
             <a href="{{ route('suppliers.index') }}" class="group flex items-center gap-4 p-3 rounded-xl hover:bg-emerald-600 hover:scale-[1.03] transition-all duration-300 ease-in-out">
                <i class="fas fa-truck text-lime-200 group-hover:animate-drive"></i>
                <span class="font-medium">Supplier</span>
            </a>
            <a href="{{ route('products.index') }}" class="group flex items-center gap-4 p-3 rounded-xl hover:bg-emerald-600 hover:scale-[1.03] transition-all duration-300 ease-in-out">
                <i class="fas fa-box-open text-lime-200 group-hover:animate-pop"></i>
                <span class="font-medium">Produk</span>
            </a>
            <a href="{{ route('transactions.index') }}" class="group flex items-center gap-4 p-3 rounded-xl hover:bg-emerald-600 hover:scale-[1.03] transition-all duration-300 ease-in-out">
                <i class="fas fa-exchange-alt text-lime-200 group-hover:animate-slide"></i>
                <span class="font-medium">Transaksi</span>
            </a>
           
        </nav>

        {{-- Footer Sidebar --}}
        <div class="absolute bottom-0 w-full p-4 text-xs text-center border-t border-emerald-600 opacity-70">
            <p>&copy; {{ date('Y') }} ParhanBZG</p>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 md:ml-64 min-h-screen flex flex-col transition-all duration-300 ease-in-out">
        
        {{-- Top Navbar (User Info) --}}
        <header class="bg-white shadow-lg px-6 py-4 flex justify-between items-center z-40">
            <button id="sidebarToggle" class="md:hidden text-gray-700 hover:text-blue-600 transition">
                <i class="fas fa-bars text-xl"></i>
            </button>
            
            @isset($header)
                <div class="flex items-center gap-3">
                    <i class="fas fa-angle-double-right text-blue-600 text-xl animate-bounce-horizontal"></i>
                    <h2 class="text-2xl font-extrabold text-gray-800">{{ $header }}</h2>
                </div>
            @else
                <h1 class="text-2xl font-extrabold text-gray-700">Dashboard</h1>
            @endisset

            <div class="flex items-center gap-4">
                @auth
                    <div class="relative group">
                        <button class="flex items-center gap-2 text-gray-700 hover:text-blue-600 transition p-2 rounded-lg">
                            <i class="fas fa-user-circle text-2xl text-blue-500"></i>
                            <span class="hidden sm:inline font-semibold">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs ml-1 transform group-hover:rotate-180 transition-transform"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 origin-top-right scale-95 group-hover:scale-100 z-50">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-gray-800 hover:bg-blue-50 rounded-t-xl flex items-center gap-3 transition">
                                <i class="fas fa-user-cog text-blue-600"></i> Profile Settings
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-3 text-gray-800 hover:bg-blue-50 rounded-b-xl flex items-center gap-3 transition">
                                    <i class="fas fa-sign-out-alt text-red-500"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 bg-blue-600 text-white rounded-full text-sm font-semibold flex items-center gap-2 shadow-lg hover:bg-blue-700 hover:shadow-xl transition-all duration-200">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                @endauth
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 p-8">
            <div class="bg-white p-8 rounded-3xl shadow-2xl hover:shadow-3xl transition-shadow duration-300">
                {{ $slot }}
            </div>
        </main>

        {{-- Footer --}}
        <footer class="bg-gradient-to-r from-blue-700 to-indigo-800">
            <div class="px-4 py-6 text-center text-white text-sm flex flex-col md:flex-row justify-between items-center gap-2">
                <div class="flex items-center gap-2">
                    <i class="fas fa-code text-yellow-300"></i>
                    <p>Powered by: <span class="font-bold">ParhanBZG</span> using <span class="font-bold">Laravel</span> & <span class="font-bold">Tailwind CSS</span></p>
                </div>
                <div class="flex justify-center gap-5 text-xl">
                    <a href="https://github.com/ParhanGanz" target="_blank" class="hover:text-yellow-300 transition-colors duration-200"><i class="fab fa-github"></i></a>
                    <a href="#" target="_blank" class="hover:text-yellow-300 transition-colors duration-200"><i class="fab fa-facebook"></i></a>
                    <a href="#" target="_blank" class="hover:text-yellow-300 transition-colors duration-200"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </footer>
    </div>

    {{-- Script to handle sidebar toggle on mobile --}}
    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const mainContent = document.querySelector('.flex-1');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            if (sidebar.classList.contains('-translate-x-full')) {
                mainContent.classList.remove('md:ml-64');
            } else {
                mainContent.classList.add('md:ml-64');
            }
        });
        {{-- Tambahkan Font Awesome di layout utama (app.blade.php) --}}
{{-- <script src="https://kit.fontawesome.com/yourkitid.js" crossorigin="anonymous"></script> --}}
    </script>
</body>
</html>