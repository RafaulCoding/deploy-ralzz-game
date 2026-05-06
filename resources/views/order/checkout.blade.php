@extends('layouts.app')

@section('title', "Checkout Top Up {$game->name} - Ralzz Game")

@section('content')
<section class="pt-28 pb-16 lg:pt-36 lg:pb-24">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm mb-8">
            <a href="{{ route('home') }}" class="text-white/30 hover:text-white/60 transition-colors">Beranda</a>
            <i class="fas fa-chevron-right text-[10px] text-white/15"></i>
            <a href="{{ route('games.show', $game->slug) }}" class="text-white/30 hover:text-white/60 transition-colors">{{ $game->name }}</a>
            <i class="fas fa-chevron-right text-[10px] text-white/15"></i>
            <span class="text-white/60">Checkout</span>
        </nav>

        <!-- Steps -->
        <div class="flex items-center justify-center gap-0 mb-12">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-xs font-bold text-white">1</div>
                <span class="text-sm font-medium text-white/80 hidden sm:inline">Pilih Paket</span>
            </div>
            <div class="w-12 sm:w-20 h-px bg-blue-500/40 mx-2"></div>
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-xs font-bold text-white ring-4 ring-blue-500/20">2</div>
                <span class="text-sm font-medium text-white hidden sm:inline">Data & Bayar</span>
            </div>
            <div class="w-12 sm:w-20 h-px bg-white/10 mx-2"></div>
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-xs font-bold text-white/25">3</div>
                <span class="text-sm font-medium text-white/25 hidden sm:inline">Selesai</span>
            </div>
        </div>

        <form action="{{ route('order.store', $game->slug) }}" method="POST" id="checkoutForm">
            @csrf
            <input type="hidden" name="product_id" id="hiddenProductId">

            <div class="grid lg:grid-cols-5 gap-8">
                <!-- Left: Form -->
                <div class="lg:col-span-3 space-y-6">

                    <!-- Selected Product -->
                    <div class="rounded-2xl border border-white/5 bg-white/[0.03] p-6">
                        <h3 class="text-sm font-semibold text-white/80 mb-4 flex items-center gap-2">
                            <i class="fas fa-box text-blue-400"></i> Paket Dipesan
                        </h3>
                        <div id="selectedProductDisplay" class="text-sm text-white/40">Memuat...</div>
                    </div>

                    <!-- Player Data -->
                    <div class="rounded-2xl border border-white/5 bg-white/[0.03] p-6">
                        <h3 class="text-sm font-semibold text-white/80 mb-4 flex items-center gap-2">
                            <i class="fas fa-user text-blue-400"></i> Data Akun
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-medium text-white/30 mb-1.5">User ID / Game ID <span class="text-red-400">*</span></label>
                                <input type="text" name="player_id" required
                                       placeholder="Contoh: 123456789"
                                       class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white text-sm placeholder:text-white/20 focus:outline-none focus:border-blue-500/50 focus:bg-white/[0.07]"
                                       value="{{ old('player_id') }}">
                                @error('player_id')
                                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-white/30 mb-1.5">Server ID <span class="text-white/15">(jika ada)</span></label>
                                <input type="text" name="server_id"
                                       placeholder="Contoh: 1234"
                                       class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white text-sm placeholder:text-white/20 focus:outline-none focus:border-blue-500/50 focus:bg-white/[0.07]"
                                       value="{{ old('server_id') }}">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-white/30 mb-1.5">Nama In-Game <span class="text-white/15">(opsional)</span></label>
                                <input type="text" name="player_name"
                                       placeholder="Contoh: Player123"
                                       class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white text-sm placeholder:text-white/20 focus:outline-none focus:border-blue-500/50 focus:bg-white/[0.07]"
                                       value="{{ old('player_name') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Contact -->
                    <div class="rounded-2xl border border-white/5 bg-white/[0.03] p-6">
                        <h3 class="text-sm font-semibold text-white/80 mb-4 flex items-center gap-2">
                            <i class="fas fa-phone text-blue-400"></i> Kontak
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-medium text-white/30 mb-1.5">Nomor WhatsApp <span class="text-red-400">*</span></label>
                                <input type="text" name="whatsapp" required
                                       placeholder="Contoh: 081234567890"
                                       class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white text-sm placeholder:text-white/20 focus:outline-none focus:border-blue-500/50 focus:bg-white/[0.07]"
                                       value="{{ old('whatsapp') }}">
                                @error('whatsapp')
                                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-white/30 mb-1.5">Email <span class="text-white/15">(opsional)</span></label>
                                <input type="email" name="email"
                                       placeholder="Contoh: email@gmail.com"
                                       class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white text-sm placeholder:text-white/20 focus:outline-none focus:border-blue-500/50 focus:bg-white/[0.07]"
                                       value="{{ old('email') }}">
                                @error('email')
                                <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-white/30 mb-1.5">Catatan <span class="text-white/15">(opsional)</span></label>
                                <textarea name="notes" rows="3"
                                          placeholder="Catatan tambahan jika ada..."
                                          class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white text-sm placeholder:text-white/20 focus:outline-none focus:border-blue-500/50 focus:bg-white/[0.07] resize-none">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Payment & Summary -->
                <div class="lg:col-span-2">
                    <div class="lg:sticky lg:top-24 space-y-6">

                        <!-- Payment Method -->
                        <div class="rounded-2xl border border-white/5 bg-white/[0.03] p-6">
                            <h3 class="text-sm font-semibold text-white/80 mb-4 flex items-center gap-2">
                                <i class="fas fa-credit-card text-blue-400"></i> Metode Pembayaran
                            </h3>

                            <!-- E-Wallet -->
                            <div class="mb-4">
                                <div class="text-[10px] font-semibold text-white/25 uppercase tracking-wider mb-2">E-Wallet</div>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach(collect($paymentMethods)->whereIn('id', ['qris','gopay','ovo','dana','shopeepay']) as $pm)
                                    <label class="payment-option flex items-center gap-2.5 p-3 rounded-xl border border-white/5 bg-white/[0.02] cursor-pointer hover:bg-white/[0.05] hover:border-white/10">
                                        <input type="radio" name="payment_method" value="{{ $pm['id'] }}" class="hidden payment-radio" required>
                                        <div class="radio-indicator w-4 h-4 rounded-full border-2 border-white/15 flex items-center justify-center flex-shrink-0">
                                            <div class="radio-dot w-2 h-2 rounded-full bg-blue-500" style="transform:scale(0)"></div>
                                        </div>
                                        <i class="{{ $pm['icon'] }} text-white/40 text-xs w-4"></i>
                                        <span class="text-xs font-medium text-white/60">{{ $pm['name'] }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Bank Transfer -->
                            <div class="mb-4">
                                <div class="text-[10px] font-semibold text-white/25 uppercase tracking-wider mb-2">Transfer Bank</div>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach(collect($paymentMethods)->whereIn('id', ['bca','bni','bri','mandiri']) as $pm)
                                    <label class="payment-option flex items-center gap-2.5 p-3 rounded-xl border border-white/5 bg-white/[0.02] cursor-pointer hover:bg-white/[0.05] hover:border-white/10">
                                        <input type="radio" name="payment_method" value="{{ $pm['id'] }}" class="hidden payment-radio">
                                        <div class="radio-indicator w-4 h-4 rounded-full border-2 border-white/15 flex items-center justify-center flex-shrink-0">
                                            <div class="radio-dot w-2 h-2 rounded-full bg-blue-500" style="transform:scale(0)"></div>
                                        </div>
                                        <i class="{{ $pm['icon'] }} text-white/40 text-xs w-4"></i>
                                        <span class="text-xs font-medium text-white/60">{{ $pm['name'] }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Convenience Store -->
                            <div>
                                <div class="text-[10px] font-semibold text-white/25 uppercase tracking-wider mb-2">Gerai</div>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach(collect($paymentMethods)->whereIn('id', ['indomaret','alfamart']) as $pm)
                                    <label class="payment-option flex items-center gap-2.5 p-3 rounded-xl border border-white/5 bg-white/[0.02] cursor-pointer hover:bg-white/[0.05] hover:border-white/10">
                                        <input type="radio" name="payment_method" value="{{ $pm['id'] }}" class="hidden payment-radio">
                                        <div class="radio-indicator w-4 h-4 rounded-full border-2 border-white/15 flex items-center justify-center flex-shrink-0">
                                            <div class="radio-dot w-2 h-2 rounded-full bg-blue-500" style="transform:scale(0)"></div>
                                        </div>
                                        <i class="{{ $pm['icon'] }} text-white/40 text-xs w-4"></i>
                                        <span class="text-xs font-medium text-white/60">{{ $pm['name'] }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                            @error('payment_method')
                            <p class="text-xs text-red-400 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Order Summary -->
                        <div class="rounded-2xl border border-white/5 bg-white/[0.03] p-6">
                            <h3 class="text-sm font-semibold text-white/80 mb-4 flex items-center gap-2">
                                <i class="fas fa-receipt text-blue-400"></i> Ringkasan Pesanan
                            </h3>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-xs text-white/35">Game</span>
                                    <span class="text-xs text-white/70">{{ $game->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-xs text-white/35">Paket</span>
                                    <span class="text-xs text-white/70" id="summaryProduct">-</span>
                                </div>
                                <div class="h-px bg-white/5"></div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-white/50">Total Bayar</span>
                                    <span class="text-lg font-bold text-white" id="summaryTotal">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <!-- Submit -->
                        <button type="submit" id="btnSubmit"
                                class="w-full py-4 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white font-semibold text-sm hover:from-blue-500 hover:to-blue-400 shadow-lg shadow-blue-500/25 disabled:opacity-40 disabled:cursor-not-allowed">
                            <i class="fas fa-paper-plane mr-2"></i> Buat Pesanan
                        </button>

                        <p class="text-[11px] text-white/20 text-center">
                            Dengan menekan tombol di atas, kamu menyetujui syarat dan ketentuan yang berlaku.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.payment-option').forEach(function(option) {
        option.addEventListener('click', function(e) {
            e.preventDefault();

            document.querySelectorAll('.payment-option').forEach(function(o) {
                o.style.borderColor = 'rgba(255,255,255,0.05)';
                o.style.backgroundColor = 'rgba(255,255,255,0.02)';
                var ind = o.querySelector('.radio-indicator');
                if (ind) {
                    ind.style.borderColor = 'rgba(255,255,255,0.15)';
                    var dot = ind.querySelector('.radio-dot');
                    if (dot) dot.style.transform = 'scale(0)';
                }
            });

            this.style.borderColor = 'rgba(59,130,246,0.4)';
            this.style.backgroundColor = 'rgba(59,130,246,0.05)';
            var ind = this.querySelector('.radio-indicator');
            if (ind) {
                ind.style.borderColor = '#3b82f6';
                var dot = ind.querySelector('.radio-dot');
                if (dot) dot.style.transform = 'scale(1)';
            }
            this.querySelector('.payment-radio').checked = true;
        });
    });

    var urlParams = new URLSearchParams(window.location.search);
    var productId = urlParams.get('product');

    if (productId) {
        document.getElementById('hiddenProductId').value = productId;
        fetchProductInfo(productId);
    } else {
        window.location.href = '{{ route("games.show", $game->slug) }}';
    }

    function fetchProductInfo(pid) {
        var products = @json($game->products);
        var product = products.find(function(p) { return p.id == pid; });

        if (product) {
            var hasDiscount = product.original_price && product.original_price > product.price;
            var discount = hasDiscount ? Math.round(((product.original_price - product.price) / product.original_price) * 100) : 0;
            var originalPriceHtml = hasDiscount
                ? '<div class="text-xs text-red-400/50 line-through mt-0.5">Rp ' + Number(product.original_price).toLocaleString('id-ID') + '</div>'
                : '';
            var discountHtml = discount > 0
                ? '<span class="text-[10px] text-red-400">Hemat ' + discount + '%</span>'
                : '';

            document.getElementById('selectedProductDisplay').innerHTML =
                '<div class="flex items-center justify-between">' +
                    '<div>' +
                        '<div class="text-sm font-semibold text-white/80">' + product.name + '</div>' +
                        originalPriceHtml +
                    '</div>' +
                    '<div class="text-right">' +
                        '<div class="text-base font-bold text-blue-400">Rp ' + Number(product.price).toLocaleString('id-ID') + '</div>' +
                        discountHtml +
                    '</div>' +
                '</div>';

            document.getElementById('summaryProduct').textContent = product.name;
            document.getElementById('summaryTotal').textContent = 'Rp ' + Number(product.price).toLocaleString('id-ID');
        } else {
            window.location.href = '{{ route("games.show", $game->slug) }}';
        }
    }

    document.getElementById('checkoutForm').addEventListener('submit', function() {
        var btn = document.getElementById('btnSubmit');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
    });
</script>
@endpush