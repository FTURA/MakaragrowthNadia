<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold">Community Hub — Forum Diskusi Tematik</h2>
            <div class="flex flex-wrap gap-2">
                @foreach ($topics as $key => $label)
                    <a href="{{ route('forum.index', ['topic' => $key]) }}"
                       class="rounded-full px-3 py-1 text-xs font-medium {{ request('topic') === $key ? 'bg-blue-950 text-white' : 'bg-white text-gray-700 border' }}">
                        {{ $label }}
                    </a>
                @endforeach
                @if (request('topic'))
                    <a href="{{ route('forum.index') }}" class="rounded-full px-3 py-1 text-xs text-red-600 underline">Reset</a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 space-y-6">
            @if (session('status'))
                <p class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p>
            @endif

            {{-- Form Buat Diskusi Baru --}}
            <form method="POST" action="{{ route('forum.store') }}" class="bg-white rounded-xl p-6 shadow-sm space-y-3">
                @csrf
                <h3 class="font-semibold text-gray-900">Mulai Diskusi Baru (+15 XP)</h3>
                <div class="grid gap-3 sm:grid-cols-3">
                    <select name="topic" class="rounded-md border-gray-300 text-sm shadow-sm">
                        @foreach ($topics as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="title" required placeholder="Judul topik diskusi atau pertanyaan..."
                           class="sm:col-span-2 rounded-md border-gray-300 text-sm shadow-sm">
                </div>
                <textarea name="body" rows="3" required placeholder="Tulis detail pertanyaan, pengalaman, atau ajakan kolaborasi..."
                          class="block w-full rounded-md border-gray-300 text-sm shadow-sm"></textarea>
                <div class="flex justify-end">
                    <x-primary-button>Publikasikan Diskusi</x-primary-button>
                </div>
            </form>

            {{-- Daftar Utas Diskusi --}}
            <div class="space-y-3">
                @forelse ($threads as $thread)
                    <a href="{{ route('forum.show', $thread) }}"
                       class="block bg-white rounded-xl p-5 shadow-sm hover:border-blue-300 border border-transparent transition">
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-900">
                                {{ $topics[$thread->topic] ?? ucfirst($thread->topic) }}
                            </span>
                            <span class="text-xs text-gray-400">{{ $thread->created_at->diffForHumans() }}</span>
                        </div>
                        <h3 class="mt-2 text-lg font-bold text-gray-900">{{ $thread->title }}</h3>
                        <p class="mt-1 text-sm text-gray-600 line-clamp-2">{{ $thread->body }}</p>
                        <div class="mt-3 flex items-center justify-between text-xs text-gray-500">
                            <span>Oleh <strong>{{ $thread->author->name }}</strong></span>
                            <span class="font-medium text-blue-700">{{ $thread->replies_count }} Balasan →</span>
                        </div>
                    </a>
                @empty
                    <div class="bg-white rounded-xl p-8 text-center shadow-sm">
                        <p class="text-sm text-gray-500">Belum ada utas diskusi pada topik ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>