<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MakaraGrowth') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
        </style>
    </head>
    <body class="bg-[#F6F7F9] text-[#1E293B] antialiased"
          x-data="{ sidebarOpen: false }"
          @keydown.window.prevent.ctrl.k="$refs.globalSearch.focus()"
          @keydown.window.prevent.meta.k="$refs.globalSearch.focus()">

        <div class="min-h-screen flex">

            {{-- SIDEBAR KIRI --}}
            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                   class="fixed inset-y-0 left-0 z-40 w-[235px] bg-white border-r border-gray-100 flex flex-col justify-between transition-transform duration-200 lg:static lg:translate-x-0 shrink-0">

                <div class="p-4 space-y-5">
                    {{-- Logo MakaraGrowth --}}
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-2 pt-1">
                        <svg class="w-7 h-7 text-[#FACC15] shrink-0" viewBox="0 0 32 32" fill="currentColor">
                            <path d="M4 22L2 10l7 5 7-9 7 9 7-5-2 12H4zm2 3h20v2H6v-2z"/>
                        </svg>
                        <span class="text-[19px] font-extrabold tracking-tight text-[#111827]">
                            MakaraGrowth
                        </span>
                    </a>

                    {{-- Menu Navigasi Utama --}}
                    <nav class="space-y-1 text-[13.5px] font-medium">
                        {{-- Home --}}
                        <a href="{{ route('dashboard') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-[#FDE047] to-[#FACC15] text-gray-900 font-bold shadow-2xs' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/>
                            </svg>
                            <span>Home</span>
                        </a>

                        {{-- My Journey --}}
                        <a href="{{ route('portfolio.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('portfolio.*') ? 'bg-gradient-to-r from-[#FDE047] to-[#FACC15] text-gray-900 font-bold shadow-2xs' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>My Journey</span>
                        </a>

                        {{-- Opportunities --}}
                        <a href="{{ route('opportunities.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('opportunities.*') ? 'bg-gradient-to-r from-[#FDE047] to-[#FACC15] text-gray-900 font-bold shadow-2xs' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2zM16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/>
                            </svg>
                            <span>Opportunities</span>
                        </a>

                        {{-- Programs (Applications & Growth+) --}}
                        <a href="{{ route('applications.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('applications.*') ? 'bg-gradient-to-r from-[#FDE047] to-[#FACC15] text-gray-900 font-bold shadow-2xs' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>Programs</span>
                        </a>

                        {{-- Community --}}
                        <a href="{{ route('forum.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('forum.*') ? 'bg-gradient-to-r from-[#FDE047] to-[#FACC15] text-gray-900 font-bold shadow-2xs' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/>
                            </svg>
                            <span>Community</span>
                        </a>

                        {{-- Mentors --}}
                        <a href="{{ route('mentors.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('mentors.*') ? 'bg-gradient-to-r from-[#FDE047] to-[#FACC15] text-gray-900 font-bold shadow-2xs' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>Mentors</span>
                        </a>

                        {{-- Companies --}}
                        <a href="{{ Auth::user()->hasAnyRole(['perusahaan', 'admin']) ? route('partner.talents') : route('opportunities.index') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('partner.*') ? 'bg-gradient-to-r from-[#FDE047] to-[#FACC15] text-gray-900 font-bold shadow-2xs' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span>Companies</span>
                        </a>

                        {{-- Messages (mengarah ke Forum / Notifikasi Sesi) --}}
                        @php
                            $unreadCount = \App\Models\MentoringSession::where('mentee_id', Auth::id())
                                ->orWhere('mentor_id', Auth::id())
                                ->whereIn('status', ['pending', 'approved'])
                                ->count();
                        @endphp
                        <a href="{{ route('mentors.index') }}"
                           class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                            <span class="flex items-center gap-3">
                                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                </svg>
                                <span>Messages</span>
                            </span>
                            @if ($unreadCount > 0)
                                <span class="flex h-5 min-w-[20px] items-center justify-center rounded-full bg-[#FDE047] px-1.5 text-[11px] font-bold text-gray-900">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </a>

                        {{-- Profile --}}
                        <a href="{{ route('academic.edit') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('academic.*') ? 'bg-gradient-to-r from-[#FDE047] to-[#FACC15] text-gray-900 font-bold shadow-2xs' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Profile</span>
                        </a>

                      @role('admin')
    <div class="pt-3 mt-3 border-t border-gray-100 space-y-1">
        <p class="px-3.5 text-[10px] font-bold uppercase tracking-wider text-gray-400">Panel Admin</p>

        {{-- Verifikasi Portofolio --}}
        <a href="{{ route('admin.portfolio.index') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.portfolio.*') ? 'bg-gradient-to-r from-[#FDE047] to-[#FACC15] text-gray-900 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            <span>Verifikasi Admin</span>
        </a>

        {{-- Buat Opportunity (Admin & Mitra) --}}
        <a href="{{ route('partner.opportunities.create') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('partner.opportunities.*') ? 'bg-gradient-to-r from-[#FDE047] to-[#FACC15] text-gray-900 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Buat Opportunity</span>
        </a>

        {{-- Tambah Mentor Baru --}}
        <a href="{{ route('admin.mentors.create') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.mentors.*') ? 'bg-gradient-to-r from-[#FDE047] to-[#FACC15] text-gray-900 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            <span>Tambah Mentor</span>
        </a>
    </div>
@endrole
                    </nav>
                </div>

                {{-- Kartu Promo Upgrade to MakaraGrowth+ dengan Ilustrasi Maskot Jakun --}}
                <div class="p-4 pt-2">
                    <div class="relative mt-6 rounded-2xl bg-[#FFFBEB] border border-[#FEF08A] pt-9 pb-4 px-4 text-center space-y-2">
                        {{-- Ilustrasi SVG Karakter Jakun UI --}}
                        <div class="absolute -top-8 left-1/2 -translate-x-1/2 w-16 h-16">
                            <svg viewBox="0 0 80 80" class="w-full h-full drop-shadow-xs">
                                <circle cx="40" cy="40" r="36" fill="#FEF3C7"/>
                                {{-- Rambut --}}
                                <path d="M22 36c0-11 8-18 18-18s18 7 18 18v14H22V36z" fill="#4A2C2A"/>
                                {{-- Wajah --}}
                                <circle cx="40" cy="36" r="12" fill="#FDE6D8"/>
                                {{-- Mata & Senyum --}}
                                <circle cx="36" cy="35" r="1.5" fill="#1F2937"/>
                                <circle cx="44" cy="35" r="1.5" fill="#1F2937"/>
                                <path d="M37 40c1.5 2 4.5 2 6 0" stroke="#1F2937" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                                {{-- Jaket Kuning UI --}}
                                <path d="M24 64c2-10 8-14 16-14s14 4 16 14H24z" fill="#FACC15"/>
                                <path d="M37 50l3 6 3-6" fill="#FFFFFF"/>
                            </svg>
                        </div>

                        <h4 class="text-[13.5px] font-extrabold text-gray-900 leading-snug">
                            Upgrade to<br>MakaraGrowth+
                        </h4>
                        <p class="text-[11px] text-gray-500 leading-relaxed">
                            Unlock exclusive benefits for your career journey.
                        </p>
                        <a href="{{ route('growth.index') }}"
                           class="mt-1 inline-flex w-full items-center justify-center gap-1.5 rounded-full bg-gradient-to-r from-[#FDE047] to-[#FACC15] py-2 text-xs font-bold text-gray-900 hover:brightness-95 transition shadow-2xs">
                            <span>Upgrade Now</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </aside>

            {{-- OVERLAY MOBILE --}}
            <div x-show="sidebarOpen" @click="sidebarOpen = false"
                 class="fixed inset-0 z-30 bg-black/30 lg:hidden" style="display: none;"></div>

            {{-- AREA KONTEN UTAMA --}}
            <div class="flex-1 flex flex-col min-w-0">

                {{-- TOPBAR --}}
                <header class="sticky top-0 z-20 bg-[#F6F7F9]/90 backdrop-blur px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 flex-1 max-w-lg">
                        <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg bg-white border border-gray-200 text-gray-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>

                        {{-- Search Bar dengan Shortcut ⌘ K --}}
                        <form method="GET" action="{{ route('opportunities.index') }}" class="w-full">
                            <div class="relative flex items-center">
                                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                                </svg>
                                <input x-ref="globalSearch" type="text" name="q" value="{{ request('q') }}"
                                       placeholder="Search opportunities, people, or programs..."
                                       class="w-full rounded-full border-gray-200 bg-white pl-10 pr-14 py-2 text-xs text-gray-700 shadow-2xs focus:border-amber-400 focus:ring-amber-400">
                                <span class="hidden sm:inline-block absolute right-3 rounded-md bg-gray-100 px-1.5 py-0.5 text-[10px] font-semibold text-gray-500">
                                    ⌘ K
                                </span>
                            </div>
                        </form>
                    </div>

                    {{-- Kanan Topbar: Notifikasi & Profil Level --}}
                    <div class="flex items-center gap-3">
                        <a href="{{ route('applications.index') }}" title="Notifikasi Lamaran"
                           class="relative flex h-9 w-9 items-center justify-center rounded-full bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 shadow-2xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <span class="absolute top-1.5 right-2 h-2 w-2 rounded-full bg-amber-400"></span>
                        </a>

                        @php
                            $topProfile = Auth::user()->profile;
                            $topLevel = $topProfile->level ?? 1;
                            $topTitle = match (true) {
                                $topLevel >= 8 => 'Future Leader',
                                $topLevel >= 5 => 'Rising Changemaker',
                                $topLevel >= 3 => 'Active Explorer',
                                default        => 'Makara Starter',
                            };
                        @endphp

                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="flex items-center gap-2.5 rounded-full bg-white border border-gray-200 py-1 pl-1.5 pr-3.5 text-xs font-medium text-gray-700 hover:bg-gray-50 shadow-2xs">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-gradient-to-br from-amber-300 to-amber-500 font-extrabold text-gray-900">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                    <span class="hidden sm:inline font-semibold text-gray-800">
                                        Level {{ $topLevel }} · {{ $topTitle }}
                                    </span>
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-xs font-bold text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-[11px] text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <x-dropdown-link :href="route('academic.edit')">Profil Akademik & Minat</x-dropdown-link>
                                <x-dropdown-link :href="route('growth.index')">Growth+ Membership</x-dropdown-link>
                                <x-dropdown-link :href="route('profile.edit')">Pengaturan Akun</x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                        Keluar
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </header>

                {{-- Page Heading untuk sub-halaman --}}
                @isset($header)
                    <div class="bg-white border-b border-gray-100 px-6 py-4">
                        <div class="max-w-7xl mx-auto">
                            {{ $header }}
                        </div>
                    </div>
                @endisset

                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>