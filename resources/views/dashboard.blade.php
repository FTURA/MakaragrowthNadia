<x-app-layout>
    <div class="px-4 sm:px-6 pb-8 pt-2 max-w-[1440px] mx-auto">
        @if (session('status'))
            <div class="mb-4 rounded-xl bg-green-100 px-4 py-3 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">

            {{-- KOLOM UTAMA TENGAH (8 KOLOM) --}}
            <div class="xl:col-span-8 space-y-5">

                {{-- 1. Greeting Banner dengan Ilustrasi Gedung Rektorat UI --}}
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-white via-[#FFFDF2] to-[#FEF3C7] border border-amber-100 px-6 py-5 flex items-center justify-between shadow-2xs">
                    <div class="space-y-1 z-10">
                        <h1 class="text-[22px] font-extrabold text-gray-900 tracking-tight">
                            Good Morning, {{ explode(' ', $user->name)[0] }} 👋
                        </h1>
                        <p class="text-xs sm:text-sm text-gray-500">
                            Let's continue your growth journey today.
                        </p>
                    </div>

                    {{-- Ilustrasi Vektor Gedung Rektorat UI --}}
                    <div class="hidden sm:block w-52 h-24 -my-3 shrink-0">
                        <svg viewBox="0 0 240 110" class="w-full h-full">
                            {{-- Bukit kuning lembut --}}
                            <path d="M0 95 Q80 65 160 85 T240 75 L240 110 L0 110 Z" fill="#FDE047" opacity="0.55"/>
                            <path d="M90 100 Q160 72 240 88 L240 110 L90 110 Z" fill="#FACC15" opacity="0.75"/>
                            {{-- Menara Rektorat UI --}}
                            <rect x="132" y="42" width="44" height="46" rx="2" fill="#FFFBEB" stroke="#F59E0B" stroke-width="1.2"/>
                            {{-- Atap Bertingkat Khas Rektorat --}}
                            <polygon points="124,42 154,24 184,42" fill="#F59E0B"/>
                            <polygon points="134,26 154,13 174,26" fill="#FBBF24"/>
                            <rect x="152" y="7" width="4" height="7" fill="#D97706"/>
                            {{-- Jendela-jendela vertikal --}}
                            <rect x="140" y="49" width="5" height="12" rx="1" fill="#FCD34D"/>
                            <rect x="151.5" y="49" width="5" height="12" rx="1" fill="#FCD34D"/>
                            <rect x="163" y="49" width="5" height="12" rx="1" fill="#FCD34D"/>
                            <rect x="140" y="66" width="5" height="12" rx="1" fill="#FCD34D"/>
                            <rect x="151.5" y="66" width="5" height="12" rx="1" fill="#FCD34D"/>
                            <rect x="163" y="66" width="5" height="12" rx="1" fill="#FCD34D"/>
                            {{-- Pohon-pohon kecil di samping gedung --}}
                            <circle cx="112" cy="74" r="10" fill="#FDE047"/>
                            <circle cx="195" cy="70" r="12" fill="#FACC15"/>
                            <circle cx="212" cy="76" r="9" fill="#FDE047"/>
                        </svg>
                    </div>
                </div>

                {{-- 2. Baris 4 Kartu Metrik --}}
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-2xs grid grid-cols-2 lg:grid-cols-4 gap-4 divide-y lg:divide-y-0 lg:divide-x divide-gray-100">
                    {{-- Growth Score dengan Circular Ring SVG --}}
                    @php
                        $circumference = 125.6;
                        $dashOffset = $circumference - ($circumference * $xpInCurrentLevel / 100);
                    @endphp
                    <div class="flex items-center gap-3 pt-2 lg:pt-0">
                        <div class="relative w-12 h-12 shrink-0">
                            <svg class="w-12 h-12 -rotate-90" viewBox="0 0 48 48">
                                <circle cx="24" cy="24" r="20" stroke="#F3F4F6" stroke-width="4.5" fill="none"/>
                                <circle cx="24" cy="24" r="20" stroke="#FACC15" stroke-width="4.5" fill="none"
                                        stroke-dasharray="{{ $circumference }}"
                                        stroke-dashoffset="{{ $dashOffset }}"
                                        stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-medium text-gray-400">Growth Score</p>
                            <p class="text-xl font-extrabold text-gray-900 leading-tight">{{ number_format($xp) }}</p>
                            <p class="text-[10.5px] font-semibold text-emerald-600">↑ +{{ $pointsThisMonth }} XP this month</p>
                        </div>
                    </div>

                    {{-- Current Level --}}
                    <div class="flex items-center gap-3 pt-3 lg:pt-0 lg:pl-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 border border-amber-200 text-amber-500">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-[11px] font-medium text-gray-400">Current Level</p>
                            <p class="text-xs font-extrabold text-gray-900 truncate">{{ $levelTitle }}</p>
                            <p class="text-[11px] font-bold text-amber-500">Level {{ $level }}</p>
                            <div class="mt-1 h-1.5 w-full rounded-full bg-gray-100 overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $xpInCurrentLevel }}%"></div>
                            </div>
                            <p class="mt-0.5 text-[9.5px] text-gray-400">{{ $xpToNextLevel }} XP to Level {{ $level + 1 }}</p>
                        </div>
                    </div>

                    {{-- Badges Earned --}}
                    <div class="flex items-center gap-3 pt-3 lg:pt-0 lg:pl-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-medium text-gray-400">Badges Earned</p>
                            <p class="text-xl font-extrabold text-gray-900 leading-tight">{{ $badgesCount }}</p>
                            <p class="text-[10.5px] font-semibold text-emerald-600">↑ Verified badges</p>
                        </div>
                    </div>

                    {{-- Programs Joined --}}
                    <div class="flex items-center gap-3 pt-3 lg:pt-0 lg:pl-4">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2zM16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-medium text-gray-400">Programs Joined</p>
                            <p class="text-xl font-extrabold text-gray-900 leading-tight">{{ $applicationsCount }}</p>
                            <p class="text-[10.5px] font-semibold text-emerald-600">↑ {{ $verifiedPortfolioCount }} portfolio works</p>
                        </div>
                    </div>
                </div>

                {{-- 3. Recommended for You --}}
                <section class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h2 class="text-[15px] font-bold text-gray-900">Recommended for You</h2>
                        <a href="{{ route('opportunities.index') }}" class="text-xs font-bold text-amber-500 hover:underline">
                            View All
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                        @php
                            $catBadge = [
                                'magang'   => ['label' => 'INTERNSHIP',  'class' => 'bg-emerald-50 text-emerald-600'],
                                'beasiswa' => ['label' => 'SCHOLARSHIP', 'class' => 'bg-sky-50 text-sky-600'],
                                'lomba'    => ['label' => 'COMPETITION', 'class' => 'bg-indigo-50 text-indigo-600'],
                                'sukarela' => ['label' => 'VOLUNTEER',   'class' => 'bg-amber-50 text-amber-600'],
                            ];
                        @endphp

                        @forelse ($recommendedOpportunities as $opp)
                            @php $badge = $catBadge[$opp->category] ?? ['label' => strtoupper($opp->category), 'class' => 'bg-gray-100 text-gray-600']; @endphp
                            <a href="{{ route('opportunities.show', $opp) }}"
                               class="bg-white rounded-2xl p-4 border border-gray-100 shadow-2xs hover:border-amber-300 transition flex flex-col justify-between space-y-3">
                                <div class="space-y-2.5">
                                    <div class="flex items-center justify-between gap-1.5">
                                        <span class="font-extrabold text-[11px] text-blue-950 truncate max-w-[85px]">
                                            {{ $opp->organization }}
                                        </span>
                                        <span class="rounded-md px-2 py-0.5 text-[9px] font-extrabold tracking-wide {{ $badge['class'] }}">
                                            {{ $badge['label'] }}
                                        </span>
                                    </div>
                                    <h3 class="text-[13.5px] font-bold text-gray-900 line-clamp-2 leading-snug">
                                        {{ $opp->title }}
                                    </h3>
                                    <p class="text-[11px] text-gray-400 flex items-center gap-1">
                                        <span>📍</span>
                                        <span class="truncate">{{ $opp->location ?? 'Jakarta · Hybrid' }}</span>
                                    </p>
                                </div>

                                <div class="pt-2 border-t border-gray-50 flex items-center justify-between text-[10.5px] text-gray-400">
                                    <span>{{ $opp->deadline ? 'Apply by ' . $opp->deadline->format('d M Y') : 'Open' }}</span>
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                    </svg>
                                </div>
                            </a>
                        @empty
                            <div class="col-span-4 bg-white rounded-2xl p-6 text-center text-xs text-gray-500 border border-gray-100">
                                Belum ada rekomendasi peluang aktif.
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- 4. Continue Your Growth --}}
                <section class="space-y-3">
                    <h2 class="text-[15px] font-bold text-gray-900">Continue Your Growth</h2>
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
                        <a href="{{ route('portfolio.create') }}"
                           class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-2xs hover:border-amber-300 flex items-center gap-3 transition">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-gray-900">Resume Review</p>
                                <p class="text-[10.5px] text-gray-400">Get verified (+50 XP)</p>
                            </div>
                        </a>

                        <a href="{{ route('opportunities.index') }}"
                           class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-2xs hover:border-amber-300 flex items-center gap-3 transition">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-gray-900">Skill Class</p>
                                <p class="text-[10.5px] text-gray-400">Explore opportunities</p>
                            </div>
                        </a>

                        <a href="{{ route('mentors.index') }}"
                           class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-2xs hover:border-amber-300 flex items-center gap-3 transition">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-gray-900">Mentor Session</p>
                                <p class="text-[10.5px] text-gray-400">Book your slot</p>
                            </div>
                        </a>

                        <a href="{{ route('forum.index') }}"
                           class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-2xs hover:border-amber-300 flex items-center gap-3 transition">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-gray-900">Networking Event</p>
                                <p class="text-[10.5px] text-gray-400">Join discussion</p>
                            </div>
                        </a>
                    </div>
                </section>

                {{-- 5. Your Journey at a Glance (Stepper Horizontal dengan Garis Putus-putus) --}}
                <section class="bg-white rounded-2xl p-5 border border-gray-100 shadow-2xs space-y-4">
                    <h2 class="text-[15px] font-bold text-gray-900">Your Journey at a Glance</h2>

                    <div class="relative">
                        {{-- Garis penghubung putus-putus horizontal di belakang lingkaran --}}
                        <div class="hidden sm:block absolute top-5 left-8 right-8 border-t-2 border-dashed border-gray-200 z-0"></div>

                        <div class="relative z-10 grid grid-cols-4 sm:grid-cols-8 gap-2 text-center">
                            @foreach ($journeySteps as $step)
                                @php
                                    $circleStyle = match($step['status']) {
                                        'completed'   => 'bg-emerald-50 text-emerald-600 border-emerald-200',
                                        'in_progress' => 'bg-amber-50 text-amber-500 border-amber-300',
                                        default       => 'bg-gray-50 text-gray-400 border-gray-200',
                                    };
                                    $labelColor = match($step['status']) {
                                        'completed'   => 'text-emerald-600',
                                        'in_progress' => 'text-amber-500',
                                        default       => 'text-gray-400',
                                    };
                                    $statusText = match($step['status']) {
                                        'completed'   => 'Completed',
                                        'in_progress' => 'In Progress',
                                        default       => 'Not Started',
                                    };
                                @endphp
                                <div class="flex flex-col items-center space-y-1.5">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full border-2 bg-white {{ $circleStyle }} text-xs font-extrabold shadow-2xs">
                                        {{ $step['icon'] }}
                                    </div>
                                    <p class="text-[11.5px] font-bold text-gray-800">{{ $step['label'] }}</p>
                                    <p class="text-[10px] font-semibold {{ $labelColor }}">{{ $statusText }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            </div>

            {{-- PANEL KANAN (4 KOLOM) --}}
            <div class="xl:col-span-4 space-y-5">

                {{-- 1. Your Growth Snapshot --}}
                <section class="bg-white rounded-2xl p-5 border border-gray-100 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-[15px] font-bold text-gray-900">Your Growth Snapshot</h2>
                        <span class="text-xs font-medium text-gray-400">This Month ▾</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-xl bg-[#FAFAFB] p-3.5 border border-gray-100">
                            <p class="text-[11px] text-gray-500">Mentoring Sessions</p>
                            <p class="mt-1 text-xl font-extrabold text-gray-900">{{ $mentoringCount }}</p>
                            <p class="text-[10.5px] font-semibold text-emerald-600">↑ Active network</p>
                        </div>

                        <div class="rounded-xl bg-[#FAFAFB] p-3.5 border border-gray-100">
                            <p class="text-[11px] text-gray-500">Growth Points</p>
                            <p class="mt-1 text-xl font-extrabold text-gray-900">+{{ $pointsThisMonth }}</p>
                            <p class="text-[10.5px] font-semibold text-emerald-600">↑ Earned XP</p>
                        </div>

                        <div class="rounded-xl bg-[#FAFAFB] p-3.5 border border-gray-100">
                            <p class="text-[11px] text-gray-500">Verified Works</p>
                            <p class="mt-1 text-xl font-extrabold text-gray-900">{{ $verifiedPortfolioCount }}</p>
                            <p class="text-[10.5px] font-semibold text-emerald-600">↑ Portfolio items</p>
                        </div>

                        <div class="rounded-xl bg-[#FAFAFB] p-3.5 border border-gray-100">
                            <p class="text-[11px] text-gray-500">Membership Tier</p>
                            <p class="mt-1 text-lg font-extrabold text-amber-500 uppercase">{{ $profile->membership_tier ?? 'explorer' }}</p>
                            <a href="{{ route('growth.index') }}" class="text-[10.5px] font-semibold text-emerald-600 hover:underline">Upgrade →</a>
                        </div>
                    </div>
                </section>

                {{-- 2. Upcoming Opportunities --}}
                <section class="bg-white rounded-2xl p-5 border border-gray-100 shadow-2xs space-y-3.5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-[15px] font-bold text-gray-900">Upcoming Opportunities</h2>
                        <a href="{{ route('opportunities.index') }}" class="text-xs font-bold text-amber-500 hover:underline">View All</a>
                    </div>

                    <div class="space-y-2.5">
                        @forelse ($upcomingOpportunities as $up)
                            <a href="{{ route('opportunities.show', $up) }}"
                               class="flex items-center justify-between gap-3 rounded-xl p-2.5 hover:bg-gray-50 border border-gray-100 transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-400 font-extrabold text-xs text-gray-900">
                                        {{ strtoupper(substr($up->organization, 0, 2)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-gray-900 truncate">{{ $up->title }}</p>
                                        <p class="text-[11px] text-gray-500 truncate">{{ $up->organization }}</p>
                                        <p class="text-[10px] text-gray-400">
                                            {{ $up->deadline ? 'Apply by ' . $up->deadline->format('d M Y') : 'Open Registration' }}
                                        </p>
                                    </div>
                                </div>
                                <span class="shrink-0 rounded-md bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-700 capitalize">
                                    {{ $up->category }}
                                </span>
                            </a>
                        @empty
                            <p class="text-xs text-gray-500">Belum ada jadwal peluang terdekat.</p>
                        @endforelse
                    </div>
                </section>

                {{-- 3. Community Activity --}}
                <section class="bg-white rounded-2xl p-5 border border-gray-100 shadow-2xs space-y-3.5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-[15px] font-bold text-gray-900">Community Activity</h2>
                        <a href="{{ route('forum.index') }}" class="text-xs font-bold text-amber-500 hover:underline">View All</a>
                    </div>

                    <div class="space-y-3.5">
                        @forelse ($recentThreads as $thread)
                            <a href="{{ route('forum.show', $thread) }}" class="flex items-start gap-3 group">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100 text-xs font-extrabold text-amber-900">
                                    {{ strtoupper(substr($thread->author->name, 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs text-gray-600 leading-snug group-hover:text-gray-900">
                                        <strong class="font-bold text-gray-900">{{ $thread->author->name }}</strong>
                                        posted a discussion in <strong class="font-bold text-gray-800">{{ ucfirst($thread->topic) }}</strong>
                                    </p>
                                    <p class="text-[10px] text-gray-400 mt-0.5">{{ $thread->created_at->diffForHumans() }}</p>
                                </div>
                            </a>
                        @empty
                            <p class="text-xs text-gray-500">Belum ada aktivitas komunitas terbaru.</p>
                        @endforelse
                    </div>
                </section>

            </div>
        </div>
    </div>
</x-app-layout>