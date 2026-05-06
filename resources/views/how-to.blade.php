@extends('layouts.app')

@section('title', 'Cara Order - Ralzz Game')

@section('content')
<section class="pt-28 pb-16 lg:pt-36 lg:pb-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-14">
            <div class="text-xs font-semibold text-blue-400 uppercase tracking-widest mb-2">Panduan</div>
            <h1 class="text-3xl lg:text-4xl font-bold text-white tracking-tight mb-3">Cara Top Up di Ralzz Game</h1>
            <p class="text-white/40 max-w-md mx-auto">Ikuti langkah-langkah mudah berikut untuk melakukan top up game favoritmu.</p>
        </div>

        <div class="space-y-6">
            <!-- Step 1 -->
            <div class="flex gap-5 p-6 rounded-2xl border border-white/5 bg-white/[0.03] group hover:border-blue-500/20 transition-colors">
                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-blue-600 to-blue-500 flex items-center justify-center text-white font-bold shadow-lg shadow-blue-500/20">1</div>
                <div>
                    <h3 class="text-base font-semibold text-white mb-1.5">Pilih Game</h3>
                    <p class="text-sm text-white/35 leading-relaxed">Buka halaman <a href="{{ route('games.index') }}" class="text-blue-400 hover:text-blue-300 transition-colors">Daftar Game</a>, lalu pilih game yang ingin kamu top up.</p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="flex gap-5 p-6 rounded-2xl border border-white/5 bg-white/[0.03] group hover:border-blue-500/20 transition-colors">
                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-blue-600 to-blue-500 flex items-center justify-center text-white font-bold shadow-lg shadow-blue-500/20">2</div>
                <div>
                    <h3 class="text-base font-semibold text-white mb-1.5">Pilih Paket Top Up</h3>
                    <p class="text-sm text-white/35 leading-relaxed">Pilih jumlah diamond/UC/VP atau paket yang sesuai dengan kebutuhanmu. Harga akan otomatis muncul di ringkasan pesanan.</p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="flex gap-5 p-6 rounded-2xl border border-white/5 bg-white/[0.03] group hover:border-blue-500/20 transition-colors">
                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-blue-600 to-blue-500 flex items-center justify-center text-white font-bold shadow-lg shadow-blue-500/20">3</div>
                <div>
                    <h3 class="text-base font-semibold text-white mb-1.5">Masukkan Data Akun</h3>
                    <p class="text-sm text-white/35 leading-relaxed">Isi User ID, Server ID (jika ada), dan nomor WhatsApp kamu. Pastikan data yang dimasukkan sudah benar.</p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="flex gap-5 p-6 rounded-2xl border border-white/5 bg-white/[0.03] group hover:border-blue-500/20 transition-colors">
                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-blue-600 to-blue-500 flex items-center justify-center text-white font-bold shadow-lg shadow-blue-500/20">4</div>
                <div>
                    <h3 class="text-base font-semibold text-white mb-1.5">Pilih Metode Pembayaran</h3>
                    <p class="text-sm text-white/35 leading-relaxed">Pilih metode pembayaran yang kamu inginkan: QRIS, e-wallet (GoPay, OVO, DANA), transfer bank, atau gerai (Indomaret/Alfamart).</p>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="flex gap-5 p-6 rounded-2xl border border-white/5 bg-white/[0.03] group hover:border-blue-500/20 transition-colors">
                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-blue-600 to-blue-500 flex items-center justify-center text-white font-bold shadow-lg shadow-blue-500/20">5</div>
                <div>
                    <h3 class="text-base font-semibold text-white mb-1.5">Buat Pesanan</h3>
                    <p class="text-sm text-white/35 leading-relaxed">Klik tombol "Buat Pesanan" dan simpan nomor pesanan yang muncul.</p>
                </div>
            </div>

            <!-- Step 6 -->
            <div class="flex gap-5 p-6 rounded-2xl border border-white/5 bg-white/[0.03] group hover:border-green-500/20 transition-colors">
                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-green-500 to-emerald-500 flex items-center justify-center text-white font-bold shadow-lg shadow-green-500/20">6</div>
                <div>
                    <h3 class="text-base font-semibold text-white mb-1.5">Bayar & Konfirmasi</h3>
                    <p class="text-sm text-white/35 leading-relaxed">Lakukan pembayaran sesuai nominal, lalu konfirmasi ke CS kami via WhatsApp. Top up akan diproses dalam hitungan detik!</p>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="text-center mt-12">
            <a href="{{ route('games.index') }}"
               class="inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-blue-600 to-blue-500 text-white font-semibold rounded-xl hover:from-blue-500 hover:to-blue-400 transition-all shadow-lg shadow-blue-500/25">
                <i class="fas fa-rocket"></i> Mulai Top Up Sekarang
            </a>
        </div>
    </div>
</section>
@endsection