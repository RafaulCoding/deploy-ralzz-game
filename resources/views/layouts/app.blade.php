<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ralzz Game - Top Up Game Termurah & Terpercaya')</title>
    <meta name="description" content="@yield('meta_description', 'Ralzz Game menyediakan layanan top up game termurah, tercepat, dan terpercaya di Indonesia.')">

    <!-- Tailwind CSS CDN — INI YANG KURANG -->
    <script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        safelist: [
            { pattern: /border-blue-500/ },
            { pattern: /bg-blue-500/ },
            'scale-100',
            'scale-0',
        ],
        theme: {
            extend: {
                colors: {
                    navy: {
                        900: '#070b1a',
                        800: '#0c1129',
                        700: '#111738',
                        600: '#171e4a',
                    }
                }
            }
        }
    }
</script>   

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>
<body class="bg-navy-900 text-white font-['Inter',sans-serif] min-h-screen antialiased">

    <!-- Background Ambient -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute top-0 left-1/4 w-[600px] h-[600px] bg-blue-600/[0.07] rounded-full blur-[150px]"></div>
        <div class="absolute bottom-0 right-1/4 w-[500px] h-[500px] bg-indigo-600/[0.06] rounded-full blur-[150px]"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-cyan-500/[0.03] rounded-full blur-[200px]"></div>
    </div>

    <!-- Navbar -->
    @include('partials.navbar')

    <!-- Main Content -->
    <main class="relative z-10">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Mobile Menu Overlay -->
    <div id="mobileMenu" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" onclick="toggleMobileMenu()"></div>
        <div class="absolute right-0 top-0 h-full w-80 max-w-[85vw] bg-navy-800 border-l border-white/10 p-6">
            <div class="flex justify-between items-center mb-8">
                <span class="text-xl font-bold bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Ralzz Game</span>
                <button onclick="toggleMobileMenu()" class="text-white/60 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <nav class="flex flex-col gap-1">
                <a href="{{ route('home') }}" class="px-4 py-3 rounded-xl text-white/80 hover:text-white hover:bg-white/5 transition-all">
                    <i class="fas fa-home w-6"></i> Beranda
                </a>
                <a href="{{ route('games.index') }}" class="px-4 py-3 rounded-xl text-white/80 hover:text-white hover:bg-white/5 transition-all">
                    <i class="fas fa-gamepad w-6"></i> Daftar Game
                </a>
                <a href="{{ route('how-to') }}" class="px-4 py-3 rounded-xl text-white/80 hover:text-white hover:bg-white/5 transition-all">
                    <i class="fas fa-book w-6"></i> Cara Order
                </a>
                <a href="{{ route('faq') }}" class="px-4 py-3 rounded-xl text-white/80 hover:text-white hover:bg-white/5 transition-all">
                    <i class="fas fa-circle-question w-6"></i> FAQ
                </a>
            </nav>
            <div class="mt-8 pt-6 border-t border-white/10">
                <a href="https://wa.me/6281234567890" target="_blank"
                   class="flex items-center justify-center gap-2 w-full py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl font-semibold hover:from-green-600 hover:to-green-700 transition-all">
                    <i class="fab fa-whatsapp text-lg"></i> Hubungi Kami
                </a>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toastContainer" class="fixed bottom-6 right-6 z-[60] flex flex-col gap-3"></div>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
            document.body.style.overflow = menu.classList.contains('hidden') ? '' : 'hidden';
        }

        function showToast(message, type = 'info') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            const colors = {
                info: 'from-blue-600 to-blue-700',
                success: 'from-green-600 to-green-700',
                error: 'from-red-600 to-red-700',
                warning: 'from-yellow-600 to-yellow-700'
            };
            const icons = {
                info: 'fa-circle-info',
                success: 'fa-circle-check',
                error: 'fa-circle-xmark',
                warning: 'fa-triangle-exclamation'
            };
            toast.className = `flex items-center gap-3 px-5 py-3 bg-gradient-to-r ${colors[type]} rounded-xl shadow-2xl text-white text-sm font-medium transform translate-x-full transition-transform duration-300`;
            toast.innerHTML = `<i class="fas ${icons[type]}"></i> ${message}`;
            container.appendChild(toast);
            requestAnimationFrame(() => {
                toast.classList.remove('translate-x-full');
                toast.classList.add('translate-x-0');
            });
            setTimeout(() => {
                toast.classList.remove('translate-x-0');
                toast.classList.add('translate-x-full');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        function formatRupiah(num) {
            return 'Rp ' + Number(num).toLocaleString('id-ID');
        }

        let lastScroll = 0;
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            if (currentScroll > lastScroll && currentScroll > 100) {
                navbar.style.transform = 'translateY(-100%)';
            } else {
                navbar.style.transform = 'translateY(0)';
            }
            lastScroll = currentScroll;
        });
    </script>

    @stack('scripts')
</body>
</html>