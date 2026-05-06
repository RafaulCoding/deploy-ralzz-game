<nav id="navbar" class="fixed top-0 left-0 right-0 z-40 transition-transform duration-300"
     style="background: rgba(7,11,26,0.85); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-bottom: 1px solid rgba(255,255,255,0.06);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-[72px]">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center shadow-lg shadow-blue-500/25 group-hover:shadow-blue-500/40 transition-shadow">
                    <i class="fas fa-bolt text-white text-sm"></i>
                </div>
                <span class="text-lg font-bold tracking-tight">
                    <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Ralzz</span>
                    <span class="text-white/90"> Game</span>
                </span>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('home') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('home') ? 'text-white bg-white/5' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('games.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('games.*') ? 'text-white bg-white/5' : '' }}">
                    Daftar Game
                </a>
                <a href="{{ route('how-to') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('how-to') ? 'text-white bg-white/5' : '' }}">
                    Cara Order
                </a>
                <a href="{{ route('faq') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-white/70 hover:text-white hover:bg-white/5 transition-all {{ request()->routeIs('faq') ? 'text-white bg-white/5' : '' }}">
                    FAQ
                </a>
            </div>

            <!-- Right Side -->
            <div class="flex items-center gap-3">
                <a href="https://wa.me/6281234567890" target="_blank"
                   class="hidden sm:flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white text-sm font-semibold rounded-lg hover:from-green-600 hover:to-emerald-700 transition-all shadow-lg shadow-green-500/20">
                    <i class="fab fa-whatsapp"></i>
                    <span>CS</span>
                </a>
                <button onclick="toggleMobileMenu()" class="md:hidden p-2 text-white/70 hover:text-white transition-colors">
                    <i class="fas fa-bars text-lg"></i>
                </button>
            </div>
        </div>
    </div>
</nav>