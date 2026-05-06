@extends('layouts.app')

@section('title', 'FAQ - Ralzz Game')

@section('content')
<section class="pt-28 pb-16 lg:pt-36 lg:pb-24">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-14">
            <div class="text-xs font-semibold text-blue-400 uppercase tracking-widest mb-2">Bantuan</div>
            <h1 class="text-3xl lg:text-4xl font-bold text-white tracking-tight mb-3">Pertanyaan yang Sering Diajukan</h1>
            <p class="text-white/40 max-w-md mx-auto">Temukan jawaban untuk pertanyaan umum seputar layanan Ralzz Game.</p>
        </div>

        <div class="space-y-3" id="faqContainer">
            @php
                $faqs = [
                    ['q' => 'Berapa lama proses top up?', 'a' => 'Proses top umumnya memakan waktu kurang dari 30 detik setelah pembayaran dikonfirmasi. Pada jam sibuk, maksimal 5 menit.'],
                    ['q' => 'Bagaimana cara mengecek User ID saya?', 'a' => 'User ID biasanya bisa ditemukan di bagian profil akun game kamu. Untuk Mobile Legends, buka profil > User ID akan terlihat di bagian bawah nama. Untuk game lainnya, cari menu "ID" atau "Profile" di dalam game.'],
                    ['q' => 'Apa yang terjadi jika saya salah memasukkan User ID?', 'a' => 'Jika terjadi kesalahan User ID, segera hubungi CS kami via WhatsApp sebelum pesanan diproses. Jika sudah diproses, kami tidak bisa melakukan refund. Pastikan selalu mengecek ulang User ID sebelum order.'],
                    ['q' => 'Metode pembayaran apa saja yang tersedia?', 'a' => 'Kami menerima pembayaran melalui QRIS, GoPay, OVO, DANA, ShopeePay, transfer bank (BCA, BNI, BRI, Mandiri), dan gerai (Indomaret, Alfamart).'],
                    ['q' => 'Apakah ada biaya admin tambahan?', 'a' => 'Tidak ada biaya admin tambahan. Harga yang tertera sudah final dan termasuk semua biaya.'],
                    ['q' => 'Bagaimana jika pembayaran saya gagal?', 'a' => 'Jika pembayaran gagal, pesanan akan otomatis dibatalkan. Kamu bisa mencoba lagi dengan metode pembayaran lain atau hubungi CS kami untuk bantuan.'],
                    ['q' => 'Apakah Ralzz Game aman dan terpercaya?', 'a' => 'Ya, Ralzz Game sudah melayani lebih dari 50.000 transaksi dengan rating 4.9/5. Kami menggunakan sistem otomatis yang aman dan data kamu terjamin kerahasiaannya.'],
                    ['q' => 'Apakah bisa top up untuk akun orang lain?', 'a' => 'Bisa! Kamu cukup memasukkan User ID akun temanmu yang ingin kamu top up. Pastikan ID yang dimasukkan sudah benar.'],
                    ['q' => 'Jam operasional Ralzz Game?', 'a' => 'Ralzz Game buka 24 jam nonstop, termasuk hari libur. Kamu bisa top up kapan saja tanpa batasan waktu.'],
                    ['q' => 'Bagaimana cara menghubungi Customer Service?', 'a' => 'Kamu bisa menghubungi CS kami melalui WhatsApp di nomor +62 812-3456-7890 atau klik tombol "CS" di navbar. CS kami siap membantu 24 jam.'],
                ];
            @endphp

            @foreach($faqs as $index => $faq)
            <div class="faq-item rounded-xl border border-white/5 bg-white/[0.03] overflow-hidden">
                <button onclick="toggleFaq(this)"
                        class="w-full flex items-center justify-between p-5 text-left hover:bg-white/[0.02] transition-colors">
                    <span class="text-sm font-medium text-white/75 pr-4">{{ $faq['q'] }}</span>
                    <i class="fas fa-chevron-down text-white/20 text-xs transition-transform duration-200 flex-shrink-0 faq-icon"></i>
                </button>
                <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                    <div class="px-5 pb-5">
                        <p class="text-sm text-white/35 leading-relaxed">{{ $faq['a'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Still Need Help -->
        <div class="mt-12 text-center p-8 rounded-2xl border border-white/5 bg-white/[0.02]">
            <i class="fas fa-headset text-2xl text-blue-400/40 mb-3"></i>
            <h3 class="text-base font-semibold text-white/80 mb-2">Masih punya pertanyaan?</h3>
            <p class="text-sm text-white/30 mb-5">Hubungi Customer Service kami yang siap membantu 24 jam.</p>
            <a href="https://wa.me/6281234567890" target="_blank"
               class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-xl hover:from-green-600 hover:to-emerald-700 transition-all shadow-lg shadow-green-500/20">
                <i class="fab fa-whatsapp"></i> Chat WhatsApp
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function toggleFaq(button) {
        const item = button.closest('.faq-item');
        const answer = item.querySelector('.faq-answer');
        const icon = item.querySelector('.faq-icon');
        const isOpen = answer.style.maxHeight && answer.style.maxHeight !== '0px';

        // Close all
        document.querySelectorAll('.faq-answer').forEach(a => a.style.maxHeight = '0px');
        document.querySelectorAll('.faq-icon').forEach(i => i.style.transform = 'rotate(0deg)');
        document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('border-blue-500/20'));

        if (!isOpen) {
            answer.style.maxHeight = answer.scrollHeight + 'px';
            icon.style.transform = 'rotate(180deg)';
            item.classList.add('border-blue-500/20');
        }
    }
</script>
@endpush