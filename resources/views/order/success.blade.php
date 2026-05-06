@extends('layouts.app')

@section('title', "Pesanan Berhasil - Ralzz Game")

@section('content')
<section class="pt-28 pb-16 lg:pt-36 lg:pb-24 min-h-screen flex items-center">
    <div class="max-w-lg mx-auto px-4 sm:px-6 w-full">

        <!-- Success Card -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center mx-auto mb-6 shadow-lg shadow-green-500/25">
                <i class="fas fa-check text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-white mb-2">Pesanan Berhasil Dibuat!</h1>
            <p class="text-sm text-white/40">Pesananmu sedang diproses. Silakan lakukan pembayaran sesuai metode yang dipilih.</p>
        </div>

        <!-- Order Details -->
        <div class="rounded-2xl border border-white/5 bg-white/[0.03] p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-medium text-white/30 uppercase tracking-wider">Nomor Pesanan</span>
                <button onclick="copyOrderNumber()" class="text-xs text-blue-400 hover:text-blue-300 transition-colors flex items-center gap-1">
                    <i class="fas fa-copy"></i> Salin
                </button>
            </div>
            <div class="text-lg font-bold text-white font-mono mb-6" id="orderNumber">{{ $order->order_number }}</div>

            <div class="space-y-3">
                <div class="flex justify-between py-2 border-b border-white/5">
                    <span class="text-xs text-white/35">Game</span>
                    <span class="text-xs text-white/70">{{ $order->game->name }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-white/5">
                    <span class="text-xs text-white/35">Paket</span>
                    <span class="text-xs text-white/70">{{ $order->product->name }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-white/5">
                    <span class="text-xs text-white/35">User ID</span>
                    <span class="text-xs text-white/70">{{ $order->player_id }}</span>
                </div>
                @if($order->server_id)
                <div class="flex justify-between py-2 border-b border-white/5">
                    <span class="text-xs text-white/35">Server ID</span>
                    <span class="text-xs text-white/70">{{ $order->server_id }}</span>
                </div>
                @endif
                <div class="flex justify-between py-2 border-b border-white/5">
                    <span class="text-xs text-white/35">Pembayaran</span>
                    <span class="text-xs text-white/70 uppercase">{{ $order->payment_method }}</span>
                </div>
                <div class="flex justify-between py-2">
                    <span class="text-sm text-white/50 font-medium">Total Bayar</span>
                    <span class="text-lg font-bold text-blue-400">{{ 'Rp ' . number_format($order->price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Status -->
        <div class="rounded-2xl border border-amber-500/10 bg-amber-500/5 p-4 mb-6">
            <div class="flex items-start gap-3">
                <i class="fas fa-clock text-amber-400 mt-0.5"></i>
                <div>
                    <div class="text-sm font-medium text-amber-400/80 mb-0.5">Menunggu Pembayaran</div>
                    <div class="text-xs text-white/30 leading-relaxed">Silakan lakukan pembayaran melalui metode yang dipilih. Pesanan akan diproses otomatis setelah pembayaran berhasil.</div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-3">
            <a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20konfirmasi%20pembayaran%20pesanan%20{{ $order->order_number }}"
               target="_blank"
               class="flex-1 flex items-center justify-center gap-2 py-3.5 rounded-xl bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold text-sm hover:from-green-600 hover:to-emerald-700 transition-all shadow-lg shadow-green-500/20">
                <i class="fab fa-whatsapp"></i> Konfirmasi via WA
            </a>
            <a href="{{ route('home') }}"
               class="flex-1 flex items-center justify-center gap-2 py-3.5 rounded-xl bg-white/5 border border-white/10 text-white/70 font-semibold text-sm hover:bg-white/10 transition-all">
                <i class="fas fa-home"></i> Beranda
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function copyOrderNumber() {
        const text = document.getElementById('orderNumber').textContent;
        navigator.clipboard.writeText(text).then(() => {
            showToast('Nomor pesanan berhasil disalin!', 'success');
        }).catch(() => {
            showToast('Gagal menyalin nomor pesanan', 'error');
        });
    }
</script>
@endpush