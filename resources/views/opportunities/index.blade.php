<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <h2 class="text-xl font-semibold">Opportunity Hub & Katalog Kesempatan</h2>

            <div class="flex items-center gap-4">
                @hasanyrole('perusahaan|admin')
                    <a href="{{ route('partner.opportunities.create') }}"
                       class="rounded-md bg-blue-950 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-900 shadow-xs transition">
                        + Buat Opportunity
                    </a>
                @endhasanyrole

                <a href="{{ route('applications.index') }}" class="text-sm font-medium text-blue-700 underline">
                    Riwayat Lamaran Saya →
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 space-y-6">

            {{-- Filter & Pencarian --}}
            <form method="GET" action="{{ route('opportunities.index') }}"
                  class="bg-white rounded-xl p-4 shadow-sm flex flex-col sm:flex-row gap-3">
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari posisi, perusahaan, atau kata kunci..."
                       class="flex-1 rounded-md border-gray-300 text-sm shadow-sm">

                <select name="category" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $key => $label)
                        <option value="{{ $key }}" @selected(request('category') === $key)>{{ $label }}</option>
                    @endforeach
                </select>

                <button type="submit"
                        class="rounded-md bg-blue-950 px-5 py-2 text-sm font-medium text-white hover:bg-blue-900">
                    Filter
                </button>
            </form>

            {{-- Grid Kartu Peluang --}}
            <div class="grid gap-5 md:grid-cols-2">
                @forelse ($opportunities as $opp)
                    <article class="bg-white rounded-xl p-6 shadow-sm flex flex-col justify-between border border-gray-100">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-full bg-yellow-100 px-3 py-0.5 text-xs font-semibold text-yellow-800">
                                    {{ $categories[$opp->category] ?? ucfirst($opp->category) }}
                                </span>
                                @if ($opp->deadline)
                                    <span class="text-xs text-gray-500">
                                        Batas: {{ $opp->deadline->translatedFormat('d M Y') }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="mt-3 text-lg font-bold text-gray-900">{{ $opp->title }}</h3>
                            <p class="text-sm font-medium text-gray-600">
                                {{ $opp->organization }} @if ($opp->location) · {{ $opp->location }} @endif
                            </p>

                            <p class="mt-3 text-sm text-gray-700 line-clamp-3">{{ $opp->description }}</p>
                        </div>

                        <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-400">Diposting {{ $opp->created_at->diffForHumans() }}</span>
                            <a href="{{ route('opportunities.show', $opp) }}"
                               class="rounded-md bg-gray-900 px-4 py-2 text-xs font-medium text-white hover:bg-gray-700">
                                Lihat Detail & Lamar
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 bg-white rounded-xl p-8 text-center shadow-sm">
                        <p class="text-sm text-gray-500">Belum ada peluang yang sesuai dengan filter Anda.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>