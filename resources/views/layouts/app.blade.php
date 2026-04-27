<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TailorPOS | @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased" x-data="{ mobileSidebarOpen: false }">
    <div class="flex h-screen overflow-hidden bg-tailor-bg">
        
        <!-- Sidebar for Desktop -->
        <aside class="w-72 luxury-sidebar text-white flex flex-col hidden lg:flex relative z-20">
            <div class="p-8">
                <div class="flex items-center gap-3 mb-10">
                    <div class="w-10 h-10 bg-gold-600 rounded-xl flex items-center justify-center gold-glow">
                        <i class="fa-solid fa-scissors text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-black tracking-tighter">مشغل الخياط</h1>
                        <p class="text-[10px] text-gold-600 font-bold uppercase tracking-widest">Premium Tailoring</p>
                    </div>
                </div>
                
                @include('layouts.navigation-links')
            </div>
            
            <div class="mt-auto p-8">
                <div class="bg-white/5 rounded-3xl p-6 border border-white/10">
                    <p class="text-xs text-gray-500 mb-2">المسؤول</p>
                    <p class="font-bold mb-4 text-white">زياد الخيـاط</p>
                    <button class="w-full py-3 bg-white/5 hover:bg-white/10 text-white rounded-xl text-sm transition font-bold border border-white/10">خروج</button>
                </div>
            </div>
        </aside>

        <!-- Mobile Sidebar (Drawer) -->
        <div x-show="mobileSidebarOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="fixed inset-0 z-40 lg:hidden flex" style="display: none;">
            
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="mobileSidebarOpen = false"></div>
            
            <!-- Sidebar Content -->
            <aside class="w-72 luxury-sidebar text-white flex flex-col relative z-50">
                <div class="p-8">
                    <div class="flex items-center justify-between mb-10">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-gold-600 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-scissors text-white text-sm"></i>
                            </div>
                            <h1 class="text-lg font-black tracking-tighter uppercase">الخياط</h1>
                        </div>
                        <button @click="mobileSidebarOpen = false" class="text-gray-400 hover:text-white">
                            <i class="fa-solid fa-times text-xl"></i>
                        </button>
                    </div>
                    @include('layouts.navigation-links')
                </div>
            </aside>
        </div>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col overflow-hidden relative">
            <!-- Topbar -->
            <header class="h-20 bg-white/30 backdrop-blur-md flex items-center justify-between px-6 lg:px-10 border-b border-gray-100 z-10 transition-all">
                <div class="flex items-center gap-4">
                    <!-- Hamburger for Mobile -->
                    <button @click="mobileSidebarOpen = true" class="lg:hidden w-10 h-10 rounded-xl bg-midnight-950/5 flex items-center justify-center text-midnight-950">
                        <i class="fa-solid fa-bars-staggered"></i>
                    </button>
                    <h2 class="text-sm lg:text-lg font-bold text-gray-800">@yield('title')</h2>
                </div>
                
                <div class="flex items-center gap-4 lg:gap-6">
                    <div class="relative hidden sm:block">
                        <i class="fa-solid fa-bell text-gray-400 hover:text-gold-600 cursor-pointer transition"></i>
                        <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </div>
                    <div class="h-10 w-10 lg:h-12 lg:w-12 rounded-2xl bg-gold-600 flex items-center justify-center text-white gold-glow font-bold text-lg shadow-lg">ز</div>
                </div>
            </header>

            <!-- Scrollable Page -->
            <div class="flex-1 overflow-y-auto p-6 lg:p-10 bg-transparent">
                <!-- Alerts / Notifications -->
                @if(session('success'))
                <div class="fixed bottom-10 left-10 z-50 glass-card bg-green-500 text-white px-8 py-5 flex items-center gap-4 shadow-2xl animate-bounce-short gold-glow border-none" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                    <p class="font-black">{{ session('success') }}</p>
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
