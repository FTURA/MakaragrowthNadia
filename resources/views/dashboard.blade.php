<x-app-layout>
    <x-slot name="header">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-xl font-semibold">Makara Nexus</h2>
        <div class="flex items-center gap-2">
            <a href="{{ route('portfolio.create') }}"
               class="rounded-md border border-gray-300 bg-white px-3.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50">
                + Tambah Portofolio
            </a>
            <a href="{{ route('opportunities.index') }}"
               class="rounded-md bg-blue-950 px-3.5 py-2 text-xs font-medium text-white hover:bg-blue-900">
                Eksplor Peluang →
            </a>
        </div>
    </div>
</x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 space-y-6">

            @if (session('status'))
                <p class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p>
            @endif

            {{-- Progres karier --}}
            <section class="bg-white rounded-xl p-6 shadow-sm">
                <div class="flex items-end justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Growth Score</p>
                        <p class="text-4xl font-bold">{{ $profile->xp }} XP</p>
                    </div>
                    <p class="text-lg font-semibold">Level {{ $profile->level }}</p>
                </div>
                <div class="mt-4 h-3 rounded-full bg-gray-200">
                    <div class="h-3 rounded-full bg-yellow-400" style="width: {{ $percent }}%"></div>
                </div>
                <p class="mt-2 text-sm text-gray-500">
                    @if ($nextXp)
                        {{ $nextXp - $profile->xp }} XP lagi menuju level berikutnya
                    @else
                        Level tertinggi tercapai
                    @endif
                </p>

                <div class="mt-5 flex flex-wrap gap-2">
                    @forelse ($badges as $b)
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-sm" title="{{ $b->description }}">
                            {{ $b->icon }} {{ $b->name }}
                        </span>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada lencana. Kumpulkan XP untuk mendapatkannya.</p>
                    @endforelse
                </div>
            </section>

            <div class="grid gap-6 lg:grid-cols-2">

                {{-- Portofolio --}}
                <section class="bg-white rounded-xl p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold">Portofolio terbaru</h3>
                        <a href="{{ route('portfolio.index') }}" class="text-sm underline text-blue-700">Lihat semua</a>
                    </div>
                    <ul class="mt-4 divide-y">
                        @forelse ($portfolio as $item)
                            <li class="py-3 flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-medium">{{ $item->title }}</p>
                                    <p class="text-sm text-gray-500">
                                        {{ ucfirst($item->type) }}
                                        @if ($item->issuer) · {{ $item->issuer }} @endif
                                    </p>
                                </div>
                                <span class="text-xs rounded px-2 py-1
                                    {{ $item->status === 'verified' ? 'bg-green-100 text-green-700' : ($item->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600') }}">
                                    {{ $item->status === 'verified' ? 'Terverifikasi' : ($item->status === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                                </span>
                            </li>
                        @empty
                            <li class="py-3 text-sm text-gray-500">
                                Belum ada riwayat.
                                <a href="{{ route('portfolio.create') }}" class="underline text-blue-700">Tambahkan portofolio pertamamu</a>.
                            </li>
                        @endforelse
                    </ul>
                </section>

                {{-- Rekomendasi --}}
                <section class="bg-white rounded-xl p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold">Rekomendasi untukmu</h3>
                        <a href="{{ route('academic.edit') }}" class="text-sm underline text-blue-700">Ubah minat</a>
                    </div>
                    <ul class="mt-4 divide-y">
                        @forelse ($recommendations as $p)
                            <li class="py-3">
                                <p class="font-medium">{{ $p->title }}</p>
                                <p class="text-sm text-gray-500">{{ ucfirst($p->type) }}</p>
                            </li>
                        @empty
                            <li class="py-3 text-sm text-gray-500">
                                Lengkapi jurusan dan minat di
                                <a href="{{ route('academic.edit') }}" class="underline text-blue-700">profil akademik</a>
                                untuk mendapat rekomendasi.
                            </li>
                        @endforelse
                    </ul>
                </section>

            </div>{{-- tutup grid Portofolio + Rekomendasi --}}

            {{-- Riwayat poin --}}
            <section class="bg-white rounded-xl p-6 shadow-sm">
                <h3 class="font-semibold">Riwayat poin</h3>
                <ul class="mt-4 divide-y">
                    @forelse ($history as $h)
                        <li class="py-2 flex justify-between text-sm">
                            <span>{{ $h->reason }}</span>
                            <span class="font-medium">+{{ $h->points }} XP</span>
                        </li>
                    @empty
                        <li class="py-2 text-sm text-gray-500">Belum ada poin.</li>
                    @endforelse
                </ul>
            </section>

        </div>
    </div>
</x-app-layout>