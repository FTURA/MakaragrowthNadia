<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('opportunities.index') }}" class="text-sm text-gray-500 hover:text-gray-800">
            ← Kembali ke Katalog Peluang
        </a>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 space-y-6">
            @if (session('status'))
                <p class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p>
            @endif

            <div class="bg-white rounded-xl p-6 sm:p-8 shadow-sm space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-yellow-100 px-3 py-0.5 text-xs font-semibold text-yellow-800">
                        {{ $categories[$opportunity->category] ?? ucfirst($opportunity->category) }}
                    </span>
                    @if ($opportunity->deadline)
                        <span class="text-xs text-gray-500">
                            · Batas pendaftaran: {{ $opportunity->deadline->translatedFormat('d F Y') }}
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl font-bold text-gray-900">{{ $opportunity->title }}</h1>
                <p class="text-base font-medium text-gray-600">
                    {{ $opportunity->organization }} @if ($opportunity->location) · {{ $opportunity->location }} @endif
                </p>

                <div class="pt-4 border-t border-gray-100 space-y-3 text-sm text-gray-700 leading-relaxed">
                    <h3 class="font-semibold text-gray-900">Deskripsi Peluang</h3>
                    <p class="whitespace-pre-line">{{ $opportunity->description }}</p>

                    @if ($opportunity->requirements)
                        <h3 class="pt-2 font-semibold text-gray-900">Kualifikasi & Persyaratan</h3>
                        <p class="whitespace-pre-line">{{ $opportunity->requirements }}</p>
                    @endif
                </div>
            </div>

            {{-- Panel Pengajuan Lamaran --}}
            <div class="bg-white rounded-xl p-6 sm:p-8 shadow-sm">
                @if ($existingApplication)
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-gray-900">Anda sudah melamar peluang ini</span>
                            @if ($existingApplication->is_priority)
                                <span class="rounded bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">
                                    ⚡ Jalur Prioritas
                                </span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-600">
                            Status saat ini: <strong class="uppercase">{{ $existingApplication->status }}</strong>
                        </p>
                        <a href="{{ route('applications.index') }}" class="inline-block text-sm text-blue-700 underline">
                            Pantau di Riwayat Lamaran Saya
                        </a>
                    </div>
                @else
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-gray-900">Ajukan Lamaran</h2>
                        @if ($isEligiblePriority)
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                                ⚡ Fasilitas Jalur Prioritas Aktif
                            </span>
                        @else
                            <span class="text-xs text-gray-500">
                                Verifikasi portofolio / upgrade Pro untuk Jalur Prioritas
                            </span>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('opportunities.apply', $opportunity) }}" class="space-y-4">
                        @csrf
                        <div>
                            <x-input-label for="cover_note" value="Catatan Singkat / Motivasi & Tautan CV" />
                            <textarea id="cover_note" name="cover_note" rows="4" required
                                      placeholder="Jelaskan secara singkat minat Anda dan cantumkan tautan Google Drive/LinkedIn jika ada. Portofolio terverifikasi Anda di MakaraGrowth akan otomatis dilampirkan."
                                      class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">{{ old('cover_note') }}</textarea>
                            <x-input-error :messages="$errors->get('cover_note')" class="mt-2" />
                        </div>

                        <x-primary-button>
                            {{ $isEligiblePriority ? 'Kirim via Jalur Prioritas (+30 XP)' : 'Kirim Lamaran (+30 XP)' }}
                        </x-primary-button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>