@extends('layouts.app')

@section('title', 'Daftar Game - Ralzz Game')

@section('content')
<section class="pt-28 pb-16 lg:pt-36 lg:pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-10">
            <div class="text-xs font-semibold text-blue-400 uppercase tracking-widest mb-2">Pilih Game</div>
            <h1 class="text-3xl lg:text-4xl font-bold text-white tracking-tight mb-3">Daftar Game</h1>
            <p class="text-white/40 max-w-lg">Temukan game yang ingin kamu top up. Tersedia berbagai macam game populer dengan harga terbaik.</p>
        </div>

        <!-- Search -->
        <div class="mb-10">
            <div class="relative max-w-md">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-white/25"></i>
                <input type="text" id="searchGame" placeholder="Cari game..."
                       class="w-full pl-11 pr-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white text-sm placeholder:text-white/25 focus:outline-none focus:border-blue-500/50 focus:bg-white/[0.07] transition-all">
            </div>
        </div>

        <!-- Game List by Category -->
        @foreach($games as $category => $categoryGames)
        <div class="mb-12 game-category" data-category="{{ $category }}">
            <div class="flex items-center gap-3 mb-6">
                <h2 class="text-lg font-bold text-white/90 capitalize">
                    {{ $category === 'mobile' ? 'Mobile Games' : 'PC Games' }}
                </h2>
                <div class="flex-1 h-px bg-white/5"></div>
                <span class="text-xs text-white/20">{{ $categoryGames->count() }} game</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                @foreach($categoryGames as $game)
                <a href="{{ route('games.show', $game->slug) }}"
                   class="game-card group rounded-2xl overflow-hidden border border-white/5 bg-white/[0.03] hover:bg-white/[0.06] hover:border-blue-500/30 transition-all duration-300 hover:-translate-y-1"
                   data-name="{{ $game->name }}">
                    <div class="aspect-[4/3] overflow-hidden bg-white/5">
                        <img src="{{ asset($game->image) }}" alt="{{ $game->name }}"
     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
     loading="lazy"
     onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($game->name) }}&background=1e40af&color=fff&size=200&bold=true';">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#070b1a] via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm font-semibold text-white/90 truncate mb-1">{{ $game->name }}</h3>
                        <p class="text-xs text-white/30 line-clamp-2 mb-3">{{ Str::limit($game->description, 60) }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-blue-400 font-medium">{{ 'Rp ' . number_format($game->products->min('price'), 0, ',', '.') }}</span>
                            <span class="text-[10px] text-white/20">{{ $game->products->count() }} item</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endforeach

        <!-- Empty State -->
        <div id="emptyState" class="hidden text-center py-20">
            <i class="fas fa-search text-4xl text-white/10 mb-4"></i>
            <p class="text-white/30">Game tidak ditemukan.</p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const searchInput = document.getElementById('searchGame');
    const gameCards = document.querySelectorAll('.game-card');
    const categories = document.querySelectorAll('.game-category');
    const emptyState = document.getElementById('emptyState');

    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();
        let anyVisible = false;

        categories.forEach(cat => {
            let catHasVisible = false;
            cat.querySelectorAll('.game-card').forEach(card => {
                const name = card.dataset.name.toLowerCase();
                const visible = name.includes(query);
                card.style.display = visible ? '' : 'none';
                if (visible) {
                    catHasVisible = true;
                    anyVisible = true;
                }
            });
            cat.style.display = catHasVisible ? '' : 'none';
        });

        emptyState.classList.toggle('hidden', anyVisible);
    });
</script>
@endpush