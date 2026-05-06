@extends('layouts.app')

@section('title', 'Ralzz Game - Top Up Game Termurah & Terpercaya')

@section('content')
<!-- Hero Section -->
<section class="relative pt-28 pb-16 lg:pt-36 lg:pb-24 overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute top-20 right-0 w-72 h-72 bg-blue-500/10 rounded-full blur-[100px]"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-indigo-500/8 rounded-full blur-[120px]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <!-- Left: Text -->
            <div class="order-2 lg:order-1">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-500/10 border border-blue-500/20 mb-6">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span>
                    <span class="text-xs font-medium text-blue-400">Buka 24 Jam Nonstop</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-[1.1] tracking-tight mb-6">
                    <span class="text-white">Top Up Game</span><br>
                    <span class="bg-gradient-to-r from-blue-400 via-cyan-400 to-blue-500 bg-clip-text text-transparent">
                        Termurah
                    </span>
                    <span class="text-white"> &</span><br>
                    <span class="bg-gradient-to-r from-cyan-400 to-indigo-400 bg-clip-text text-transparent">
                        Terpercaya
                    </span>
                </h1>

                <p class="text-base lg:text-lg text-white/50 leading-relaxed mb-8 max-w-lg">
                    Isi diamond, UC, VP, dan item game favoritmu dengan harga paling murah. Proses instan, aman, dan tanpa ribet.
                </p>

                <div class="flex flex-wrap gap-4 mb-10">
                    <a href="{{ route('games.index') }}"
                       class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-500 text-white font-semibold rounded-xl hover:from-blue-500 hover:to-blue-400 transition-all shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40">
                        <i class="fas fa-gamepad"></i> Mulai Top Up
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank"
                       class="inline-flex items-center gap-2 px-6 py-3 bg-white/5 border border-white/10 text-white/80 font-semibold rounded-xl hover:bg-white/10 hover:border-white/20 transition-all">
                        <i class="fab fa-whatsapp text-green-400"></i> Tanya CS
                    </a>
                </div>

                <!-- Stats -->
                <div class="flex items-center gap-8 lg:gap-12">
                    <div>
                        <div class="text-2xl lg:text-3xl font-bold text-white">50K+</div>
                        <div class="text-xs text-white/35 mt-0.5">Transaksi</div>
                    </div>
                    <div class="w-px h-10 bg-white/10"></div>
                    <div>
                        <div class="text-2xl lg:text-3xl font-bold text-white">12+</div>
                        <div class="text-xs text-white/35 mt-0.5">Game Tersedia</div>
                    </div>
                    <div class="w-px h-10 bg-white/10"></div>
                    <div>
                        <div class="text-2xl lg:text-3xl font-bold text-white">4.9</div>
                        <div class="text-xs text-white/35 mt-0.5 flex items-center gap-1">
                            <i class="fas fa-star text-yellow-400 text-[10px]"></i> Rating
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Featured Game Cards Stacked -->
            <div class="order-1 lg:order-2 relative">
                <div class="relative">
                    <!-- Background glow -->
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500/20 to-indigo-500/20 rounded-3xl blur-2xl scale-95"></div>

                    <!-- Main Card -->
                    @if($featuredGames->count() > 0)
                    <div class="relative rounded-2xl overflow-hidden border border-white/10 bg-white/5 backdrop-blur-sm p-6">
                        <div class="text-xs font-medium text-white/30 uppercase tracking-wider mb-4">Game Pilihan</div>
                        <div class="space-y-3">
                            @foreach($featuredGames->take(4) as $index => $game)
                            <a href="{{ route('games.show', $game->slug) }}"
                               class="flex items-center gap-4 p-3 rounded-xl hover:bg-white/5 transition-all group">
                                <div class="w-14 h-14 rounded-xl overflow-hidden bg-white/5 flex-shrink-0 border border-white/5">
                                    <img src="{{ asset($game->image) }}" alt="{{ $game->name }}"
     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
     onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($game->name) }}&background=1e40af&color=fff&size=200&bold=true';">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-semibold text-white/90 group-hover:text-white transition-colors">{{ $game->name }}</div>
                                    <div class="text-xs text-white/30 mt-0.5">{{ $game->products->count() }} produk tersedia</div>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <div class="text-xs text-white/25">Mulai</div>
                                    <div class="text-sm font-bold text-blue-400">{{ 'Rp ' . number_format($game->products->min('price'), 0, ',', '.') }}</div>
                                </div>
                                <i class="fas fa-chevron-right text-white/15 group-hover:text-white/40 group-hover:translate-x-1 transition-all text-xs"></i>
                            </a>
                            @endforeach
                        </div>
                        <a href="{{ route('games.index') }}"
                           class="mt-4 flex items-center justify-center gap-2 py-2.5 rounded-xl border border-white/10 text-sm text-white/50 hover:text-white hover:border-white/20 hover:bg-white/5 transition-all">
                            Lihat Semua Game <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                    @endif
                </div>

                <!-- Floating Badge -->
                <div class="absolute -top-3 -right-3 lg:top-4 lg:-right-6 px-3 py-2 rounded-xl bg-gradient-to-br from-blue-400 to-cyan-400 shadow-lg shadow-blue-500/30 z-10">
    <div class="text-[10px] font-bold text-navy-900 uppercase tracking-wider">Harga Terbaik</div>
</div>
            </div>
        </div>
    </div>
</section>

<!-- Popular Games Section -->
<section class="py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10">
            <div>
                <div class="text-xs font-semibold text-blue-400 uppercase tracking-widest mb-2">Paling Banyak Dipesan</div>
                <h2 class="text-2xl lg:text-3xl font-bold text-white tracking-tight">Game Populer</h2>
            </div>
            <a href="{{ route('games.index') }}" class="hidden sm:flex items-center gap-1.5 text-sm text-white/40 hover:text-white transition-colors">
                Semua Game <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($popularGames as $game)
            <a href="{{ route('games.show', $game->slug) }}"
               class="group relative rounded-2xl overflow-hidden border border-white/5 bg-white/[0.03] hover:bg-white/[0.06] hover:border-blue-500/30 transition-all duration-300 hover:-translate-y-1">
                <!-- Image -->
                <div class="aspect-square overflow-hidden bg-white/5">
                    <img src="{{ asset($game->image) }}" alt="{{ $game->name }}"
     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
     loading="lazy"
     onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($game->name) }}&background=1e40af&color=fff&size=200&bold=true';">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#070b1a] via-transparent to-transparent"></div>
                </div>

                <!-- Info -->
                <div class="absolute bottom-0 left-0 right-0 p-4">
                    <h3 class="text-sm font-semibold text-white truncate">{{ $game->name }}</h3>
                    <div class="flex items-center justify-between mt-1.5">
                        <span class="text-xs text-blue-400 font-medium">{{ 'Rp ' . number_format($game->products->min('price'), 0, ',', '.') }}</span>
                        <span class="text-[10px] text-white/25">{{ $game->products->count() }} item</span>
                    </div>
                </div>

                <!-- Hover Arrow -->
                <div class="absolute top-3 right-3 w-7 h-7 rounded-full bg-white/10 backdrop-blur-sm flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                    <i class="fas fa-arrow-right text-white text-[10px]"></i>
                </div>
            </a>
            @endforeach
        </div>

        <div class="sm:hidden mt-6 text-center">
            <a href="{{ route('games.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-white/10 text-sm text-white/50 hover:text-white hover:border-white/20 transition-all">
                Lihat Semua Game <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</section>

<!-- Why Choose Us - Bento Grid -->
<section class="py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <div class="text-xs font-semibold text-blue-400 uppercase tracking-widest mb-2">Kenapa Ralzz Game?</div>
            <h2 class="text-2xl lg:text-3xl font-bold text-white tracking-tight">Keunggulan Kami</h2>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Big Card -->
            <div class="col-span-2 row-span-2 rounded-2xl border border-white/5 bg-gradient-to-br from-blue-500/10 to-indigo-500/5 p-8 flex flex-col justify-between relative overflow-hidden">
                <div class="absolute top-0 right-0 w-40 h-40 bg-blue-500/10 rounded-full blur-[60px]"></div>
                <div>
                    <div class="w-12 h-12 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mb-4">
                        <i class="fas fa-bolt text-blue-400 text-lg"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Proses Super Cepat</h3>
                    <p class="text-sm text-white/40 leading-relaxed max-w-sm">Pesanan diproses secara otomatis dalam hitungan detik. Tidak perlu menunggu lama, langsung masuk ke akun gamemu.</p>
                </div>
                <div class="mt-6 text-4xl font-extrabold text-blue-400/30">&lt; 30<span class="text-lg font-medium">detik</span></div>
            </div>

            <!-- Small Cards -->
            <div class="rounded-2xl border border-white/5 bg-white/[0.03] p-6 hover:bg-white/[0.05] transition-colors">
                <div class="w-10 h-10 rounded-xl bg-green-500/10 border border-green-500/20 flex items-center justify-center mb-3">
                    <i class="fas fa-shield-halved text-green-400"></i>
                </div>
                <h3 class="text-sm font-semibold text-white mb-1">100% Aman</h3>
                <p class="text-xs text-white/30 leading-relaxed">Transaksi terjamin aman dan terpercaya</p>
            </div>

            <div class="rounded-2xl border border-white/5 bg-white/[0.03] p-6 hover:bg-white/[0.05] transition-colors">
                <div class="w-10 h-10 rounded-xl bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center mb-3">
                    <i class="fas fa-tag text-cyan-400"></i>
                </div>
                <h3 class="text-sm font-semibold text-white mb-1">Harga Murah</h3>
                <p class="text-xs text-white/30 leading-relaxed">Jaminan harga termurah se-Indonesia</p>
            </div>

            <div class="rounded-2xl border border-white/5 bg-white/[0.03] p-6 hover:bg-white/[0.05] transition-colors">
                <div class="w-10 h-10 rounded-xl bg-purple-500/10 border border-purple-500/20 flex items-center justify-center mb-3">
                    <i class="fas fa-headset text-purple-400"></i>
                </div>
                <h3 class="text-sm font-semibold text-white mb-1">CS 24 Jam</h3>
                <p class="text-xs text-white/30 leading-relaxed">Layanan pelanggan siap membantu kapan saja</p>
            </div>

            <div class="rounded-2xl border border-white/5 bg-white/[0.03] p-6 hover:bg-white/[0.05] transition-colors">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center mb-3">
                    <i class="fas fa-rotate-left text-amber-400"></i>
                </div>
                <h3 class="text-sm font-semibold text-white mb-1">Garansi Retur</h3>
                <p class="text-xs text-white/30 leading-relaxed">Uang kembali jika pesanan gagal diproses</p>
            </div>
        </div>
    </div>
</section>

<!-- All Games Horizontal Scroll -->
<section class="py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10">
            <div>
                <div class="text-xs font-semibold text-blue-400 uppercase tracking-widest mb-2">Lainnya</div>
                <h2 class="text-2xl lg:text-3xl font-bold text-white tracking-tight">Semua Game</h2>
            </div>
        </div>

        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-3">
            @foreach($allGames as $game)
            <a href="{{ route('games.show', $game->slug) }}"
               class="group flex flex-col items-center gap-2.5 p-3 rounded-xl hover:bg-white/5 transition-all">
                <div class="w-full aspect-square rounded-xl overflow-hidden bg-white/5 border border-white/5 group-hover:border-blue-500/30 transition-colors">
                 <img src="{{ asset($game->image) }}" alt="{{ $game->name }}"
     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
     loading="lazy"
     onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($game->name) }}&background=1e40af&color=fff&size=200&bold=true';">
                </div>
                <span class="text-[11px] font-medium text-white/50 group-hover:text-white/80 text-center leading-tight transition-colors line-clamp-2">{{ $game->name }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl overflow-hidden border border-white/10">
            <!-- Background -->
            <div class="absolute inset-0 bg-gradient-to-br from-blue-600/20 via-indigo-600/15 to-cyan-600/20"></div>
            <div class="absolute inset-0 bg-[#0a0e27]/60"></div>
            <div class="absolute top-0 right-1/4 w-64 h-64 bg-blue-500/20 rounded-full blur-[80px]"></div>
            <div class="absolute bottom-0 left-1/4 w-48 h-48 bg-cyan-500/15 rounded-full blur-[60px]"></div>

            <div class="relative z-10 px-8 py-14 lg:px-16 lg:py-20 text-center">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-tight mb-4">
                    Siap Top Up Game Favoritmu?
                </h2>
                <p class="text-white/40 max-w-md mx-auto mb-8">
                    Jangan buang waktu! Top up sekarang dengan harga termurah dan proses tercepat hanya di Ralzz Game.
                </p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ route('games.index') }}"
                       class="inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-blue-600 to-blue-500 text-white font-semibold rounded-xl hover:from-blue-500 hover:to-blue-400 transition-all shadow-lg shadow-blue-500/25">
                        <i class="fas fa-rocket"></i> Top Up Sekarang
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank"
                       class="inline-flex items-center gap-2 px-8 py-3.5 bg-white/5 border border-white/10 text-white/80 font-semibold rounded-xl hover:bg-white/10 transition-all">
                        <i class="fab fa-whatsapp text-green-400"></i> Chat WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection