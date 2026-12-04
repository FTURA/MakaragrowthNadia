<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Riwayat Lamaran Saya</h2>
            <a href="{{ route('opportunities.index') }}"
               class="rounded-md bg-blue-950 px-4 py-2 text-sm text-white hover:bg-blue-900">
                Cari Peluang
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 space-y-4">
            @if (session('status'))
                <p class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p>
            @endif

            @forelse ($applications as $app)
                <article class="bg-white rounded-xl p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700">
                                {{ $categories[$app->opportunity->category] ?? $app->opportunity->category }}
                            </span>
                            @if ($app->is_priority)
                                <span class="rounded bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">
                                    ⚡ Jalur Prioritas
                                </span>
                            @endif
                        </div>

                        <h3 class="mt-1 font-semibold text-gray-900">{{ $app->opportunity->title }}</h3>
                        <p class="text-sm text-gray-500">
                            {{ $app->opportunity->organization }} · Dilamar {{ $app->created_at->translatedFormat('d M Y') }}
                        </p>

                        @if ($app->reviewer_notes)
                            <p class="mt-2 rounded bg-blue-50 p-2 text-xs text-blue-900">
                                <strong>Catatan Reviewer:</strong> {{ $app->reviewer_notes }}
                            </p>
                        @endif
                    </div>

                    <div class="shrink-0">
                        @php
                            $badgeStyle = match($app->status) {
                                'accepted'  => 'bg-green-100 text-green-700',
                                'rejected'  => 'bg-red-100 text-red-700',
                                'reviewing' => 'bg-blue-100 text-blue-700',
                                default     => 'bg-gray-100 text-gray-700',
                            };
                            $statusLabel = match($app->status) {
                                'accepted'  => 'Diterima',
                                'rejected'  => 'Ditolak',
                                'reviewing' => 'Sedang Ditinjau',
                                default     => 'Terkirim',
                            };
                        @endphp
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $badgeStyle }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                </article>
            @empty
                <div class="bg-white rounded-xl p-8 text-center shadow-sm">
                    <p class="text-sm text-gray-500">Anda belum melamar peluang apa pun.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>