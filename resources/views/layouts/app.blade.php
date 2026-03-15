{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dwitama CRM')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand:        '#C41E1E',
                        'brand-dark': '#A01818',
                        'brand-pale': '#FFF1F1',
                        'brand-soft': '#FDE8E8',
                        ink:          '#0F0F0F',
                        'ink-2':      '#3A3A3A',
                        'ink-3':      '#6B6B6B',
                        'ink-4':      '#9A9A9A',
                        's1':         '#FFFFFF',
                        's2':         '#F8F8F7',
                        's3':         '#F0EFED',
                        'b1':         '#E8E7E5',
                        'b2':         '#D4D3D0',
                        'sidebar-bg': '#0F1117',
                    },
                    fontFamily: {
                        display: ['"Instrument Serif"', 'serif'],
                        body:    ['Inter', 'sans-serif'],
                    },
                    keyframes: {
                        fadeUp: {
                            '0%':   { opacity: '0', transform: 'translateY(12px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    },
                    animation: {
                        'fu1': 'fadeUp 0.4s ease 0.04s forwards',
                        'fu2': 'fadeUp 0.4s ease 0.08s forwards',
                        'fu3': 'fadeUp 0.4s ease 0.12s forwards',
                        'fu4': 'fadeUp 0.4s ease 0.16s forwards',
                    }
                }
            }
        }
    </script>

    <style>
        * { font-family: 'Inter', sans-serif; }
        body { overflow: hidden; }

        /* Sidebar transition (desktop collapse) */
        #sidebar { transition: width 0.28s cubic-bezier(0.4,0,0.2,1), transform 0.28s cubic-bezier(0.4,0,0.2,1); }
        #sidebar.collapsed { width: 72px !important; }
        #sidebar.collapsed .nav-label,
        #sidebar.collapsed .sb-title,
        #sidebar.collapsed .profile-info,
        #sidebar.collapsed .sec-lbl,
        #sidebar.collapsed .user-details {
            opacity: 0; pointer-events: none; width: 0; margin: 0; padding: 0; overflow: hidden; border: none;
        }
        #sidebar.collapsed .nav-item {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
            margin-left: 0.5rem;
            margin-right: 0.5rem;
        }
        #sidebar.collapsed .logo-section {
            padding-left: 0;
            padding-right: 0;
            justify-content: center;
        }
        #sidebar.collapsed .logo-wrapper {
            justify-content: center;
        }
        #sidebar.collapsed .profile-container {
            padding-left: 0;
            padding-right: 0;
            justify-content: center;
            background: transparent;
            border-color: transparent;
        }
        #sidebar.collapsed .profile-section {
            padding-left: 0;
            padding-right: 0;
        }
        #sidebar.collapsed .logout-btn {
            display: none;
        }
        .nav-label, .sb-title, .profile-info, .sec-lbl, .user-details {
            transition: opacity 0.18s ease, width 0.28s ease, padding 0.28s ease, margin 0.28s ease;
            white-space: nowrap;
        }

        /* Mobile sidebar overlay */
        @media (max-width: 767px) {
            #sidebar {
                position: fixed;
                top: 0; left: 0; bottom: 0;
                z-index: 50;
                transform: translateX(-100%);
                width: 280px !important;
            }
            #sidebar.collapsed {
                width: 280px !important;
                transform: translateX(-100%);
            }
            #sidebar.mobile-open {
                transform: translateX(0) !important;
            }
            #sidebar-backdrop {
                transition: opacity 0.28s ease;
            }
        }

        @media (min-width: 768px) {
            #sidebar-backdrop { display: none !important; }
        }

        /* Scrollbar */
        #main-content::-webkit-scrollbar { width: 4px; }
        #main-content::-webkit-scrollbar-track { background: transparent; }
        #main-content::-webkit-scrollbar-thumb { background: #E0E0E0; border-radius: 4px; }
        #main-content::-webkit-scrollbar-thumb:hover { background: #D0D0D0; }
        #sidebar nav::-webkit-scrollbar { display: none; }

        /* Topbar glass */
        .topbar-glass {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>
    @stack('styles')
</head>

<body class="flex bg-s2 min-h-screen">

    {{-- ── SIDEBAR BACKDROP (mobile only) ── --}}
    <div id="sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40 hidden" onclick="closeMobileSidebar()"></div>

    {{-- ── SIDEBAR ── --}}
    @include('layouts.partials.sidebar')

    {{-- ── MAIN ── --}}
    <div id="main-content" class="flex flex-col flex-1 min-w-0 overflow-y-auto h-screen">

        {{-- TOPBAR --}}
        <div class="topbar-glass sticky top-0 z-10 border-b border-b1/60 px-4 sm:px-6 py-3 flex items-center justify-between">

            {{-- Left --}}
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()"
                    class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-s2 transition-all duration-200 text-ink-3 hover:text-ink">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="h-6 w-px bg-gradient-to-b from-transparent via-b1 to-transparent hidden sm:block mx-1"></div>
           
            </div>

            {{-- Right --}}
            <div class="flex items-center gap-2">

             

                {{-- Notif --}}
                <button class="relative w-9 h-9 flex items-center justify-center rounded-xl hover:bg-s2 transition-all duration-200 group">
                    <svg class="w-[18px] h-[18px] text-ink-3 group-hover:text-ink transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-brand rounded-full ring-2 ring-white"></span>
                </button>

                {{-- Divider --}}
                <div class="w-px h-6 bg-b1 mx-1 hidden sm:block"></div>

                {{-- Avatar --}}
                <div class="flex items-center gap-2.5 cursor-pointer select-none hover:bg-s2 rounded-xl px-2 py-1.5 transition-all duration-200">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-red-500 to-red-700
                                flex items-center justify-center text-white text-[11px] font-semibold shadow-md shadow-red-500/15">
                        {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-[13px] text-ink font-medium leading-none">
                            {{ Auth::user()->name ?? 'User' }}
                        </p>
                        <p class="text-[10px] text-ink-4 leading-none mt-0.5">
                            {{ Auth::user()->role ?? 'Admin' }}
                        </p>
                    </div>
                    <svg class="w-3.5 h-3.5 text-ink-4 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>
        </div>  

        {{-- PAGE CONTENT --}}
        <main class="flex-1 p-4 sm:p-6">
            @yield('content')
        </main>
    </div>

    {{-- ── CHATBOT ── --}}

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const isMobile = window.innerWidth < 768;

            if (isMobile) {
                // Mobile: slide in/out
                sidebar.classList.toggle('mobile-open');
                backdrop.classList.toggle('hidden', !sidebar.classList.contains('mobile-open'));
            } else {
                // Desktop: collapse
                sidebar.classList.toggle('collapsed');
            }
        }

        function closeMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.remove('mobile-open');
            backdrop.classList.add('hidden');
        }

        // Close mobile sidebar on resize to desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) {
                closeMobileSidebar();
            }
        });

        // Close mobile sidebar when clicking a nav link
        document.querySelectorAll('#sidebar a.nav-item').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth < 768) {
                    closeMobileSidebar();
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>