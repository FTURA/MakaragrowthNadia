<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold">Direktori Talenta UI (Mitra Perusahaan)</h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('partner.opportunities.create') }}"
                   class="rounded-md bg-blue-950 px-3.5 py-2 text-xs font-medium text-white hover:bg-blue-900">
                    + Buka Rekrutmen / Proyek
                </a>
                <a href="{{ route('partner.applications') }}"
                   class="rounded-md border border-gray-300 bg-white px-3.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50">
                    Tinjau Berkas Lamaran
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 space-y-6">
            <form method="GET" action="{{ route('partner.talents') }}"
                  class="bg-white rounded-xl p-4 shadow-sm flex flex-col sm:flex-row gap-3">
                <input type="text" name="jurusan" value="{{ request('jurusan') }}"
                       placeholder="Filter jurusan (misal: Sistem Informasi, Ilmu Komputer, Manajemen)..."
                       class="flex-1 rounded-md border-gray-300 text-sm shadow-sm">
                <input type="number" name="min_xp" value="{{ request('min_xp') }}"
                       placeholder="Minimal XP (misal: 50)"
                       class="sm:w-48 rounded-md border-gray-300 text-sm shadow-sm">
                <button type="submit"
                        class="rounded-md bg-gray-900 px-5 py-2 text-sm font-medium text-white hover:bg-gray-700">
                    Cari Talenta
                </button>
            </form>

            <div class="grid gap-5 md:grid-cols-2">
                @forelse ($talents as $student)
                    <article class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 space-y-3">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $student->name }}</h3>
                                <p class="text-sm text-gray-600">
                                    {{ $student->profile->jurusan ?? 'Jurusan belum diisi' }}
                                    @if ($student->profile?->angkatan) · Angkatan {{ $student->profile->angkatan }} @endif
                                </p>
                            </div>
                            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-bold text-blue-900">
                                Level {{ $student->profile->level ?? 1 }} · {{ $student->profile->xp ?? 0 }} XP
                            </span>
                        </div>

                        @if ($student->profile?->minat)
                            <p class="text-xs text-gray-500">
                                <strong>Minat:</strong> {{ $student->profile->minat }}
                            </p>
                        @endif

                        <div class="pt-3 border-t border-gray-100">
                            <p class="text-xs font-semibold text-gray-700 mb-2">
                                Portofolio Terverifikasi ({{ $student->portfolioItems->count() }}):
                            </p>
                            @if ($student->portfolioItems->isEmpty())
                                <p class="text-xs text-gray-400">Belum ada portofolio terverifikasi.</p>
                            @else
                                <ul class="space-y-1">
                                    @foreach ($student->portfolioItems as $item)
                                        <li class="flex items-center justify-between text-xs bg-green-50 text-green-900 px-2.5 py-1.5 rounded">
                                            <span>✓ {{ $item->title }} ({{ ucfirst($item->type) }})</span>
                                            @if ($item->verification_code)
                                                <a href="{{ route('portfolio.verify', $item->verification_code) }}" target="_blank"
                                                   class="underline font-medium">Cek Sertifikat</a>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="pt-2 flex justify-end">
                            <a href="mailto:{{ $student->email }}?subject=Undangan%20Rekrutmen%20via%20MakaraGrowth"
                               class="text-xs font-semibold text-blue-700 hover:underline">
                                Hubungi Kandidat ({{ $student->email }}) →
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 bg-white rounded-xl p-8 text-center shadow-sm">
                        <p class="text-sm text-gray-500">Belum ada profil mahasiswa yang sesuai kriteria pencarian.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>