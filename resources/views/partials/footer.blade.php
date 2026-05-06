<footer class="relative z-10 border-t border-white/5" style="background: rgba(7,11,26,0.95);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Brand -->
            <div class="lg:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 mb-4">
                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center">
                        <i class="fas fa-bolt text-white text-sm"></i>
                    </div>
                    <span class="text-lg font-bold">
                        <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Ralzz</span>
                        <span class="text-white/90"> Game</span>
                    </span>
                </a>
                <p class="text-white/40 text-sm leading-relaxed mb-5">
                    Tempat top up game termurah, tercepat, dan terpercaya di Indonesia. Proses otomatis 24 jam nonstop.
                </p>
                <div class="flex items-center gap-3">
                    <a href="#" class="w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center text-white/40 hover:text-blue-400 hover:bg-blue-400/10 transition-all">
                        <i class="fab fa-instagram text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center text-white/40 hover:text-blue-400 hover:bg-blue-400/10 transition-all">
                        <i class="fab fa-facebook-f text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center text-white/40 hover:text-blue-400 hover:bg-blue-400/10 transition-all">
                        <i class="fab fa-tiktok text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center text-white/40 hover:text-blue-400 hover:bg-blue-400/10 transition-all">
                        <i class="fab fa-youtube text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-sm font-semibold text-white/80 uppercase tracking-wider mb-4">Menu</h4>
                <ul class="space-y-2.5">
                    <li><a href="{{ route('home') }}" class="text-sm text-white/40 hover:text-white/80 transition-colors">Beranda</a></li>
                    <li><a href="{{ route('games.index') }}" class="text-sm text-white/40 hover:text-white/80 transition-colors">Daftar Game</a></li>
                    <li><a href="{{ route('how-to') }}" class="text-sm text-white/40 hover:text-white/80 transition-colors">Cara Order</a></li>
                    <li><a href="{{ route('faq') }}" class="text-sm text-white/40 hover:text-white/80 transition-colors">FAQ</a></li>
                </ul>
            </div>

            <!-- Popular Games -->
            <div>
                <h4 class="text-sm font-semibold text-white/80 uppercase tracking-wider mb-4">Game Populer</h4>
                <ul class="space-y-2.5">
                    <li><a href="{{ route('games.show', 'mobile-legends') }}" class="text-sm text-white/40 hover:text-white/80 transition-colors">Mobile Legends</a></li>
                    <li><a href="{{ route('games.show', 'free-fire') }}" class="text-sm text-white/40 hover:text-white/80 transition-colors">Free Fire</a></li>
                    <li><a href="{{ route('games.show', 'pubg-mobile') }}" class="text-sm text-white/40 hover:text-white/80 transition-colors">PUBG Mobile</a></li>
                    <li><a href="{{ route('games.show', 'genshin-impact') }}" class="text-sm text-white/40 hover:text-white/80 transition-colors">Genshin Impact</a></li>
                    <li><a href="{{ route('games.show', 'valorant') }}" class="text-sm text-white/40 hover:text-white/80 transition-colors">Valorant</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="text-sm font-semibold text-white/80 uppercase tracking-wider mb-4">Kontak</h4>
                <ul class="space-y-3">
                    <li class="flex items-start gap-3">
                        <i class="fab fa-whatsapp text-green-400 mt-0.5"></i>
                        <a href="https://wa.me/6285863879716" class="text-sm text-white/40 hover:text-white/80 transition-colors">+62 812-3456-7890</a>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-envelope text-blue-400 mt-0.5"></i>
                        <a href="mailto:ralzstore03@gmail.com" class="text-sm text-white/40 hover:text-white/80 transition-colors">support@ralzzgame.com</a>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fas fa-clock text-cyan-400 mt-0.5"></i>
                        <span class="text-sm text-white/40">24 Jam Nonstop</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Payment Logos -->
        <div class="mt-10 pt-8 border-t border-white/5">
            <p class="text-xs text-white/25 text-center mb-4">Metode Pembayaran</p>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <span class="px-3 py-1.5 rounded-md bg-white/5 text-xs text-white/30 font-medium">QRIS</span>
                <span class="px-3 py-1.5 rounded-md bg-white/5 text-xs text-white/30 font-medium">GoPay</span>
                <span class="px-3 py-1.5 rounded-md bg-white/5 text-xs text-white/30 font-medium">OVO</span>
                <span class="px-3 py-1.5 rounded-md bg-white/5 text-xs text-white/30 font-medium">DANA</span>
                <span class="px-3 py-1.5 rounded-md bg-white/5 text-xs text-white/30 font-medium">ShopeePay</span>
                <span class="px-3 py-1.5 rounded-md bg-white/5 text-xs text-white/30 font-medium">BCA</span>
                <span class="px-3 py-1.5 rounded-md bg-white/5 text-xs text-white/30 font-medium">BNI</span>
                <span class="px-3 py-1.5 rounded-md bg-white/5 text-xs text-white/30 font-medium">BRI</span>
                <span class="px-3 py-1.5 rounded-md bg-white/5 text-xs text-white/30 font-medium">Mandiri</span>
                <span class="px-3 py-1.5 rounded-md bg-white/5 text-xs text-white/30 font-medium">Indomaret</span>
                <span class="px-3 py-1.5 rounded-md bg-white/5 text-xs text-white/30 font-medium">Alfamart</span>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-white/5 text-center">
            <p class="text-xs text-white/20">&copy; {{ date('Y') }} Ralzz Game. All rights reserved.</p>
        </div>
    </div>
</footer>