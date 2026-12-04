<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Verifikasi Portofolio (Admin)</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 space-y-4">
            @if (session('status'))
                <p class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p>
            @endif

            @forelse ($items as $item)
                <article class="bg-white rounded-xl p-5 shadow-sm flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="rounded bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800">
                                {{ ucfirst($item->type) }}
                            </span>
                            <span class="text-xs text-gray-500">
                                Diajukan oleh <strong class="text-gray-800">{{ $item->user->name }}</strong> ({{ $item->user->email }})
                            </span>
                        </div>

                        <h3 class="font-semibold text-gray-900 text-lg">{{ $item->title }}</h3>

                        <p class="text-sm text-gray-500">
                            @if ($item->issuer) Penerbit: {{ $item->issuer }} @endif
                            @if ($item->completed_at) · Selesai: {{ $item->completed_at->translatedFormat('d M Y') }} @endif
                        </p>

                        @if ($item->description)
                            <p class="pt-1 text-sm text-gray-700">{{ $item->description }}</p>
                        @endif

                        @if ($item->file_path)
                            <div class="pt-2">
                                <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank"
                                   class="inline-flex items-center text-sm font-medium text-blue-700 underline hover:text-blue-900">
                                    Lihat Dokumen Bukti ↗
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="flex sm:flex-col items-center sm:items-end gap-2 shrink-0">
                        <form method="POST" action="{{ route('admin.portfolio.approve', $item) }}">
                            @csrf
                            <button type="submit"
                                    class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
                                Setujui (+50 XP)
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.portfolio.reject', $item) }}"
                              onsubmit="return confirm('Yakin ingin menolak item ini?')">
                            @csrf
                            <button type="submit"
                                    class="rounded-md bg-red-100 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-200">
                                Tolak
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="bg-white rounded-xl p-8 text-center shadow-sm">
                    <p class="text-gray-500 text-sm">Tidak ada portofolio yang menunggu verifikasi saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>