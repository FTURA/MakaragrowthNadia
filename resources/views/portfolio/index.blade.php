<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Portofolio saya</h2>
            <a href="{{ route('portfolio.create') }}"
               class="rounded-md bg-gray-900 px-4 py-2 text-sm text-white hover:bg-gray-700">Tambah</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 space-y-4">
            @if (session('status'))
                <p class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p>
            @endif

            @forelse ($items as $item)
                <article class="bg-white rounded-xl p-5 shadow-sm flex items-start justify-between gap-4">
                    <div>
                        <p class="font-semibold">{{ $item->title }}</p>
                        <p class="text-sm text-gray-500">
                            {{ $types[$item->type] ?? $item->type }}
                            @if ($item->issuer) · {{ $item->issuer }} @endif
                            @if ($item->completed_at) · {{ $item->completed_at->translatedFormat('d M Y') }} @endif
                        </p>
                        @if ($item->description)
                            <p class="mt-2 text-sm text-gray-700">{{ $item->description }}</p>
                        @endif

                        @if ($item->file_path || ($item->status === 'verified' && $item->verification_code))
                            <div class="mt-2 flex flex-wrap items-center gap-4">
                                @if ($item->file_path)
                                    <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank"
                                       class="text-sm underline text-blue-700">Lihat bukti</a>
                                @endif

                                @if ($item->status === 'verified' && $item->verification_code)
                                    <a href="{{ route('portfolio.verify', $item->verification_code) }}" target="_blank"
                                       class="text-sm underline text-green-700">Halaman verifikasi</a>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-col items-end gap-2">
                        <span class="text-xs rounded px-2 py-1
                            {{ $item->status === 'verified' ? 'bg-green-100 text-green-700' : ($item->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600') }}">
                            {{ $item->status === 'verified' ? 'Terverifikasi' : ($item->status === 'rejected' ? 'Ditolak' : 'Menunggu') }}
                        </span>

                        @if ($item->status !== 'verified')
                            <form method="POST" action="{{ route('portfolio.destroy', $item) }}"
                                  onsubmit="return confirm('Hapus item ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs text-red-600 underline">Hapus</button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <p class="bg-white rounded-xl p-6 text-sm text-gray-500 shadow-sm">
                    Belum ada riwayat. Tambahkan pelatihan, proyek, atau sertifikat pertamamu.
                </p>
            @endforelse
        </div>
    </div>
</x-app-layout>