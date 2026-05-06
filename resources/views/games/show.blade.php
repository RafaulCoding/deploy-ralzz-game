@extends('layouts.app')

@section('title', "Top Up {$game->name} - Ralzz Game")

@section('content')
<section class="pt-28 pb-16 lg:pt-36 lg:pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm mb-8">
            <a href="{{ route('home') }}" class="text-white/30 hover:text-white/60 transition-colors">Beranda</a>
            <i class="fas fa-chevron-right text-[10px] text-white/15"></i>
            <a href="{{ route('games.index') }}" class="text-white/30 hover:text-white/60 transition-colors">Daftar Game</a>
            <i class="fas fa-chevron-right text-[10px] text-white/15"></i>
            <span class="text-white/60">{{ $game->name }}</span>
        </nav>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Left: Game Info + Products -->
            <div class="lg:col-span-2">
                <!-- Game Header -->
                <div class="flex flex-col sm:flex-row items-start gap-5 mb-8 p-6 rounded-2xl border border-white/5 bg-white/[0.03]">
                    <div class="w-20 h-20 rounded-xl overflow-hidden bg-white/5 border border-white/5 flex-shrink-0">
    <img src="{{ asset($game->image) }}" alt="{{ $game->name }}"
         class="w-full h-full object-cover"
         onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($game->name) }}&background=1e40af&color=fff&size=200&bold=true';">
</div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <h1 class="text-xl lg:text-2xl font-bold text-white">{{ $game->name }}</h1>
                            <span class="px-2 py-0.5 rounded-md bg-blue-500/10 border border-blue-500/20 text-[10px] font-semibold text-blue-400 uppercase">{{ $game->category }}</span>
                        </div>
                        <p class="text-sm text-white/35 leading-relaxed">{{ $game->description }}</p>
                    </div>
                </div>

                <!-- Products -->
                <div class="mb-4">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-white/80">Pilih Paket</h2>
                        <span class="text-xs text-white/25">{{ $game->products->count() }} paket tersedia</span>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-3" id="productList">
                        @foreach($game->products as $product)
                        <label class="product-option relative flex items-center gap-4 p-4 rounded-xl border border-white/5 bg-white/[0.02] cursor-pointer hover:bg-white/[0.05] hover:border-white/10 transition-all group"
                               data-price="{{ $product->price }}"
                               data-name="{{ $product->name }}"
                               data-id="{{ $product->id }}">
                            <input type="radio" name="product_id" value="{{ $product->id }}"
                                   class="hidden product-radio" required>
                            <!-- Radio Indicator -->
                            <div class="w-5 h-5 rounded-full border-2 border-white/15 flex items-center justify-center flex-shrink-0 transition-colors group-[.selected]:border-blue-500">
                                <div class="w-2.5 h-2.5 rounded-full bg-blue-500 scale-0 transition-transform group-[.selected]:scale-100"></div>
                            </div>
                            <!-- Info -->
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-semibold text-white/80 group-[.selected]:text-white transition-colors">{{ $product->name }}</div>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-sm font-bold text-blue-400">{{ 'Rp ' . number_format($product->price, 0, ',', '.') }}</span>
                                    @if($product->discount_percent)
                                    <span class="text-[10px] text-red-400/70 line-through">{{ 'Rp ' . number_format($product->original_price, 0, ',', '.') }}</span>
                                    <span class="px-1.5 py-0.5 rounded bg-red-500/10 text-[10px] font-bold text-red-400">-{{ $product->discount_percent }}%</span>
                                    @endif
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right: Order Summary Sticky -->
            <div class="lg:col-span-1">
                <div class="lg:sticky lg:top-24">
                    <div class="rounded-2xl border border-white/5 bg-white/[0.03] p-6" style="backdrop-filter: blur(10px);">
                        <h3 class="text-base font-semibold text-white mb-5 flex items-center gap-2">
                            <i class="fas fa-receipt text-blue-400"></i> Ringkasan
                        </h3>

                        <div class="space-y-4 mb-6">
                            <div>
                                <label class="block text-xs font-medium text-white/30 mb-1.5">Game</label>
                                <div class="text-sm font-semibold text-white/80">{{ $game->name }}</div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-white/30 mb-1.5">Paket</label>
                                <div class="text-sm text-white/40" id="selectedProduct">Belum dipilih</div>
                            </div>
                            <div class="h-px bg-white/5"></div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-white/40">Total</span>
                                <span class="text-xl font-bold text-white" id="totalPrice">Rp 0</span>
                            </div>
                        </div>

                        <button id="btnOrder"
                                class="w-full py-3.5 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white font-semibold text-sm hover:from-blue-500 hover:to-blue-400 transition-all shadow-lg shadow-blue-500/20 disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:from-blue-600 disabled:hover:to-blue-500"
                                disabled>
                            <i class="fas fa-shopping-cart mr-2"></i> Lanjut ke Pembayaran
                        </button>

                        <p class="text-[11px] text-white/20 text-center mt-3">Pilih paket terlebih dahulu</p>
                    </div>

                    <!-- Info Box -->
                    <div class="mt-4 p-4 rounded-xl bg-amber-500/5 border border-amber-500/10">
                        <div class="flex items-start gap-2.5">
                            <i class="fas fa-circle-info text-amber-400/60 mt-0.5 text-xs"></i>
                            <div class="text-xs text-white/35 leading-relaxed">
                                Pastikan <strong class="text-white/50">User ID</strong> dan <strong class="text-white/50">Server ID</strong> sudah benar sebelum melakukan pembayaran.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Games -->
        @if($relatedGames->count())
        <div class="mt-16 pt-12 border-t border-white/5">
            <h2 class="text-lg font-semibold text-white/80 mb-6">Game Terkait</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($relatedGames as $relGame)
                <a href="{{ route('games.show', $relGame->slug) }}"
                   class="group flex items-center gap-3 p-3 rounded-xl border border-white/5 bg-white/[0.02] hover:bg-white/[0.05] hover:border-white/10 transition-all">
                    <div class="w-12 h-12 rounded-lg overflow-hidden bg-white/5 flex-shrink-0">
    <img src="{{ asset($relGame->image) }}" alt="{{ $relGame->name }}"
         class="w-full h-full object-cover"
         onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ urlencode($relGame->name) }}&background=1e40af&color=fff&size=200&bold=true';">
</div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-white/70 group-hover:text-white/90 truncate transition-colors">{{ $relGame->name }}</div>
                        <div class="text-xs text-blue-400">{{ 'Rp ' . number_format($relGame->products->min('price'), 0, ',', '.') }}</div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
    const productOptions = document.querySelectorAll('.product-option');
    const btnOrder = document.getElementById('btnOrder');
    const selectedProductEl = document.getElementById('selectedProduct');
    const totalPriceEl = document.getElementById('totalPrice');

    productOptions.forEach(option => {
        option.addEventListener('click', () => {
            productOptions.forEach(o => o.classList.remove('selected', 'border-blue-500/40', 'bg-blue-500/5'));
            option.classList.add('selected', 'border-blue-500/40', 'bg-blue-500/5');
            option.querySelector('.product-radio').checked = true;

            const price = option.dataset.price;
            const name = option.dataset.name;

            selectedProductEl.textContent = name;
            selectedProductEl.classList.remove('text-white/40');
            selectedProductEl.classList.add('text-white/80');
            totalPriceEl.textContent = 'Rp ' + Number(price).toLocaleString('id-ID');

            btnOrder.disabled = false;
            btnOrder.closest('div').querySelector('p:last-child').textContent = 'Klik untuk melanjutkan pesanan';
        });
    });

    btnOrder.addEventListener('click', () => {
        const selected = document.querySelector('.product-radio:checked');
        if (selected) {
            window.location.href = '{{ route("order.create", $game->slug) }}?product=' + selected.value;
        }
    });
</script>
@endpush