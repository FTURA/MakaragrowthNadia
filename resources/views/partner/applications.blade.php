<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold">Peninjauan Berkas Lamaran</h2>
            <a href="{{ route('partner.talents') }}" class="text-sm font-medium text-blue-700 underline">
                ← Kembali ke Direktori Talenta
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 space-y-4">
            @if (session('status'))
                <p class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p>
            @endif

            @forelse ($applications as $app)
                <article class="bg-white rounded-xl p-6 shadow-sm border {{ $app->is_priority ? 'border-amber-300' : 'border-gray-100' }} space-y-3">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-bold text-gray-900">{{ $app->user->name }}</h3>
                                @if ($app->is_priority)
                                    <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800">
                                        ⚡ Jalur Prioritas
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500">
                                {{ $app->user->profile->jurusan ?? 'Mahasiswa UI' }} ·
                                Level {{ $app->user->profile->level ?? 1 }} ({{ $app->user->profile->xp ?? 0 }} XP) ·
                                Melamar posisi: <strong class="text-gray-800">{{ $app->opportunity->title }}</strong>
                            </p>
                        </div>
                        <span class="text-xs text-gray-400">{{ $app->created_at->diffForHumans() }}</span>
                    </div>

                    <div class="rounded-lg bg-gray-50 p-3 text-sm text-gray-700">
                        <strong class="text-xs uppercase text-gray-500 block mb-1">Catatan / Tautan Berkas Pelamar:</strong>
                        {{ $app->cover_note }}
                    </div>

                    <form method="POST" action="{{ route('partner.applications.update', $app) }}"
                          class="pt-2 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                        @csrf
                        @method('PATCH')

                        <select name="status" class="rounded-md border-gray-300 text-xs shadow-sm">
                            <option value="submitted" @selected($app->status === 'submitted')>Terkirim (Baru)</option>
                            <option value="reviewing" @selected($app->status === 'reviewing')>Sedang Ditinjau</option>
                            <option value="accepted"  @selected($app->status === 'accepted')>Diterima / Lolos</option>
                            <option value="rejected"  @selected($app->status === 'rejected')>Ditolak</option>
                        </select>

                        <input type="text" name="reviewer_notes" value="{{ $app->reviewer_notes }}"
                               placeholder="Catatan hasil peninjauan berkas untuk pelamar..."
                               class="flex-1 rounded-md border-gray-300 text-xs shadow-sm">

                        <button type="submit"
                                class="rounded-md bg-blue-950 px-4 py-2 text-xs font-medium text-white hover:bg-blue-900">
                            Simpan Keputusan
                        </button>
                    </form>
                </article>
            @empty
                <div class="bg-white rounded-xl p-8 text-center shadow-sm">
                    <p class="text-sm text-gray-500">Belum ada lamaran masuk.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>