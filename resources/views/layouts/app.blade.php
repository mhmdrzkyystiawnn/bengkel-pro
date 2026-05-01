<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bengkel Motor Pro - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .font-display { font-family: 'Bebas Neue', sans-serif; }

        .nav-glass {
            background: linear-gradient(135deg, #1e3a5f 0%, #1d4ed8 100%);
            box-shadow: 0 2px 20px rgba(29, 78, 216, 0.3);
        }

        .nav-link {
            position: relative;
            color: rgba(255,255,255,0.8);
            transition: color 0.2s;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px; left: 0;
            width: 0; height: 2px;
            background: #fff;
            border-radius: 2px;
            transition: width 0.2s;
        }
        .nav-link:hover { color: #fff; }
        .nav-link:hover::after { width: 100%; }

        .btn-profile-dropdown {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            color: #fff;
            padding: 6px 14px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.2s;
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-profile-dropdown:hover {
            background: rgba(255,255,255,0.25);
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 10px);
            width: 180px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            overflow: hidden;
            z-index: 100;
            border: 1px solid rgba(0,0,0,0.05);
        }
        .dropdown-menu.show { display: block; animation: slideDown 0.2s ease-out; }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 10px 16px;
            color: #374151;
            font-size: 0.875rem;
            transition: background 0.2s;
            gap: 10px;
        }
        .dropdown-item:hover { background: #f3f4f6; color: #1d4ed8; }

        .btn-nav-register {
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: #fff;
            padding: 7px 18px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.2s;
            box-shadow: 0 2px 10px rgba(249,115,22,0.35);
        }
        .btn-nav-register:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(249,115,22,0.45);
        }

        #mobile-menu { display: none; }
        #mobile-menu.open { display: block; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

<!-- Navigation -->
<nav class="nav-glass sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-white bg-opacity-20 flex items-center justify-center">
                    <i class="fas fa-motorcycle text-white text-base"></i>
                </div>
                <span class="font-display text-2xl text-white tracking-wide leading-none">Bengkel Pro</span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-6">
                <a href="/" class="nav-link">Home</a>
                <a href="/katalog" class="nav-link">Katalog</a>
                <a href="{{ route('booking.index') }}" class="nav-link">Booking</a>

                @auth
                    <div class="relative">
                        <button id="profileDropdownBtn" class="btn-profile-dropdown">
                            <div class="w-6 h-6 rounded-full bg-blue-500 flex items-center justify-center text-[10px]">
                                <i class="fas fa-user"></i>
                            </div>
                            <span>{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down text-[10px] opacity-70"></i>
                        </button>
                        
                        <!-- Dropdown Content -->
                        <div id="profileDropdown" class="dropdown-menu">
                            <div class="px-4 py-2 border-bottom bg-gray-50">
                                <p class="text-[10px] uppercase tracking-wider text-gray-400 font-bold">Menu User</p>
                            </div>
                            <a href="{{ route('dashboard') }}" class="dropdown-item">
                                <i class="fas fa-columns w-4"></i> Dashboard
                            </a>
                            <hr class="border-gray-100">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item w-full text-left text-red-600 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt w-4 text-red-500"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Login</a>
                    <a href="{{ route('register') }}" class="btn-nav-register">
                        <i class="fas fa-user-plus mr-1.5 text-xs"></i>Daftar
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger -->
            <button id="hamburger" class="md:hidden text-white text-xl focus:outline-none">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="md:hidden border-t border-white border-opacity-10">
        <div class="container mx-auto px-4 py-4 flex flex-col gap-3">
            <a href="/" class="text-white text-opacity-80 hover:text-white text-sm font-medium py-1">Home</a>
            <a href="/katalog" class="text-white text-opacity-80 hover:text-white text-sm font-medium py-1">Katalog</a>
            <a href="{{ route('booking.index') }}" class="text-white text-opacity-80 hover:text-white text-sm font-medium py-1">Booking</a>
            
            @auth
                <div class="mt-2 pt-4 border-t border-white border-opacity-10">
                    <p class="text-white text-xs opacity-50 mb-3 uppercase tracking-widest font-bold">Akun: {{ Auth::user()->name }}</p>
                    <a href="{{ route('dashboard') }}" class="text-white hover:text-blue-200 text-sm font-medium py-2 flex items-center gap-2">
                        <i class="fas fa-columns opacity-70"></i> Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="w-full bg-red-500 bg-opacity-20 border border-red-500 border-opacity-30 text-red-200 text-sm font-bold py-2.5 rounded-lg flex items-center justify-center gap-2">
                            <i class="fas fa-sign-out-alt"></i> Keluar
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="text-white text-opacity-80 hover:text-white text-sm font-medium py-1">Login</a>
                <a href="{{ route('register') }}" class="btn-nav-register text-center">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="container mx-auto px-4 py-8 flex-grow">
    @yield('content')
</main>

<!-- Footer -->
<footer class="bg-gray-900 text-white mt-auto">
    <div class="container mx-auto px-4 pt-10 pb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
            <!-- Brand -->
            <div>
                <div class="flex items-center gap-2.5 mb-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center">
                        <i class="fas fa-motorcycle text-white text-base"></i>
                    </div>
                    <span class="font-display text-2xl text-white tracking-wide">Bengkel Pro</span>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Servis profesional untuk motor kesayangan Anda dengan teknisi berpengalaman dan bergaransi.
                </p>
            </div>

            <!-- Jam Buka -->
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-widest text-gray-500 mb-4">Jam Operasional</h4>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-gray-400">Senin – Jumat</span><span class="text-white">08.00 – 17.00</span></div>
                    <div class="flex justify-between"><span class="text-gray-400">Sabtu</span><span class="text-white">08.00 – 15.00</span></div>
                    <div class="flex justify-between"><span class="text-gray-400">Minggu</span><span class="text-red-400">Tutup</span></div>
                </div>
            </div>

            <!-- Kontak -->
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-widest text-gray-500 mb-4">Hubungi Kami</h4>
                <div class="space-y-3">
                    <a href="#" class="flex items-center gap-3 text-sm text-gray-400 hover:text-white transition">
                        <i class="fas fa-phone text-blue-500"></i> (021) 123-4567
                    </a>
                    <a href="#" class="flex items-center gap-3 text-sm text-gray-400 hover:text-white transition">
                        <i class="fab fa-whatsapp text-green-500"></i> WhatsApp Kami
                    </a>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-800 pt-6 text-center text-gray-600 text-xs">
            &copy; {{ date('Y') }} Bengkel Motor Pro &middot; Semua Hak Dilindungi
        </div>
    </div>
</footer>

<script>
    // Mobile menu toggle
    document.getElementById('hamburger').addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('open');
    });

    // Profile dropdown toggle (Desktop)
    const profileBtn = document.getElementById('profileDropdownBtn');
    const profileDropdown = document.getElementById('profileDropdown');

    if (profileBtn) {
        profileBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        window.addEventListener('click', function() {
            if (profileDropdown.classList.contains('show')) {
                profileDropdown.classList.remove('show');
            }
        });
    }
</script>

</body>
</html>