<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'DESK & CO.') }}</title>

    <!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F2ECE1;
            color: #2B241E;
        }
        .font-editorial {
            font-family: 'Playfair Display', Georgia, serif;
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #EAE2D3;
        }
        ::-webkit-scrollbar-thumb {
            background: #C4B194;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #7C522B;
        }
    </style>
    @stack('styles')
</head>
<body class="antialiased selection:bg-[#7C522B]/20 selection:text-[#2B241E]">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- Mobile Top Header -->
        <header class="lg:hidden flex items-center justify-between px-5 py-4 bg-[#E4D4BA] sticky top-0 z-30">
            <a href="{{ route('dashboard') }}" class="font-editorial text-xl font-semibold tracking-wider text-[#2B241E]">
                D &amp; CO.
            </a>
            <button id="mobile-menu-btn" type="button" class="p-2 rounded-lg text-[#544638] hover:bg-[#D8C4A4] focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </header>

        <!-- Sidebar Backdrop (Mobile) -->
        <div id="sidebar-backdrop" class="fixed inset-0 bg-[#2B241E]/30 backdrop-blur-xs z-30 hidden lg:hidden"></div>

        <!-- Left Navigation Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-[#E4D4BA] transform -translate-x-full lg:translate-x-0 lg:static lg:inset-auto transition-transform duration-200 ease-in-out flex flex-col justify-between">
            <div>
                <!-- Brand Header -->
                <div class="pt-7 pb-4 px-7">
                    <a href="{{ route('dashboard') }}" class="flex flex-col">
                        <span class="font-editorial text-xl font-semibold tracking-[0.14em] text-[#2B241E]">
                            DESK &amp; CO.
                        </span>
                        <span class="text-[10px] uppercase tracking-[0.2em] text-[#786552] mt-1">
                            Client &amp; Billing Portal
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <nav class="px-4 py-3 space-y-1">
                    <p class="px-3.5 pb-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-[#85715C]">
                        Workspace
                    </p>

                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#D5C09E] text-[#2B241E] font-semibold' : 'text-[#544638] hover:bg-[#DECBA9]/75 hover:text-[#2B241E]' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('dashboard') ? 'text-[#7C522B]' : 'text-[#6E5C4A]' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- Clients -->
                    <a href="{{ route('clients.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('clients.*') ? 'bg-[#D5C09E] text-[#2B241E] font-semibold' : 'text-[#544638] hover:bg-[#DECBA9]/75 hover:text-[#2B241E]' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('clients.*') ? 'text-[#7C522B]' : 'text-[#6E5C4A]' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Clients</span>
                    </a>

                    <!-- Invoices -->
                    <a href="{{ route('invoices.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('invoices.*') ? 'bg-[#D5C09E] text-[#2B241E] font-semibold' : 'text-[#544638] hover:bg-[#DECBA9]/75 hover:text-[#2B241E]' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('invoices.*') ? 'text-[#7C522B]' : 'text-[#6E5C4A]' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Invoices</span>
                    </a>
                </nav>

                <!-- Quick Actions Section -->
                <div class="px-4 pt-5">
                    <p class="px-3.5 pb-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-[#85715C]">
                        Quick Create
                    </p>
                    <div class="space-y-1">
                        <a href="{{ route('clients.create') }}"
                           class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-medium text-[#544638] hover:bg-[#DECBA9]/75 hover:text-[#2B241E] transition-colors">
                            <span class="w-5 h-5 rounded-md bg-[#D5C09E] text-[#7C522B] flex items-center justify-center font-bold">+</span>
                            <span>New Client</span>
                        </a>
                        <a href="{{ route('invoices.create') }}"
                           class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-medium text-[#544638] hover:bg-[#DECBA9]/75 hover:text-[#2B241E] transition-colors">
                            <span class="w-5 h-5 rounded-md bg-[#D5C09E] text-[#7C522B] flex items-center justify-center font-bold">+</span>
                            <span>New Invoice</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sidebar Footer -->
            <div class="px-7 py-6">
                <div class="flex items-center justify-between text-xs text-[#786552]">
                    <div>
                        <p class="font-medium text-[#2B241E]">Workspace Active</p>
                        <p class="text-[11px] mt-0.5">Focus &middot; Plan &middot; Grow</p>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-[#3F6B4D]" title="Database Connected"></span>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 bg-[#F2ECE1]">

            <!-- Top Bar -->
            <header class="pt-7 pb-3 px-6 lg:px-10 flex items-center justify-between bg-[#F2ECE1]">
                <div>
                    <h1 class="font-editorial text-2xl font-semibold text-[#2B241E] tracking-tight">
                        @yield('page-title', 'Dashboard')
                    </h1>
                    @hasSection('page-subtitle')
                        <p class="text-xs text-[#786552] mt-0.5">@yield('page-subtitle')</p>
                    @endif
                </div>

                <div class="flex items-center gap-3">
                    @yield('header-actions')

                    <div class="hidden sm:flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full bg-[#E4D4BA] flex items-center justify-center text-xs font-semibold text-[#7C522B]">
                            FM
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Body -->
            <main class="flex-1 px-6 lg:px-10 pt-3 pb-8 max-w-7xl w-full mx-auto">

                <!-- Flash Success Message -->
                @if (session('success'))
                    <div class="mb-6 flex items-center justify-between gap-4 px-4 py-3.5 rounded-xl bg-[#E4F0E7] text-[#264D32] text-sm">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0 text-[#3F6B4D]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#264D32]/75 hover:text-[#264D32] text-xs font-medium">
                            Dismiss
                        </button>
                    </div>
                @endif

                <!-- Flash Error Message -->
                @if (session('error'))
                    <div class="mb-6 flex items-center justify-between gap-4 px-4 py-3.5 rounded-xl bg-[#FBEAE9] text-[#7E2B2B] text-sm">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0 text-[#A63B3B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#7E2B2B]/75 hover:text-[#7E2B2B] text-xs font-medium">
                            Dismiss
                        </button>
                    </div>
                @endif

                <!-- Main Yield Content -->
                @yield('content')
            </main>

            <!-- Subtle Footer -->
            <footer class="px-6 lg:px-10 py-5 text-xs text-[#85715C] flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>DESK &amp; CO. &mdash; Client &amp; Invoice Management Portal</span>
                <span>Built with Laravel &amp; Tailwind CSS</span>
            </footer>
        </div>
    </div>

    <!-- Mobile Sidebar Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('mobile-menu-btn');
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');

            function toggleSidebar() {
                sidebar.classList.toggle('-translate-x-full');
                backdrop.classList.toggle('hidden');
            }

            if (btn && sidebar && backdrop) {
                btn.addEventListener('click', toggleSidebar);
                backdrop.addEventListener('click', toggleSidebar);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>