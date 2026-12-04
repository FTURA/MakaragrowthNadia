<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('forum.index') }}" class="text-sm text-gray-500 hover:text-gray-800">
            ← Kembali ke Forum Diskusi
        </a>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 space-y-6">
            @if (session('status'))
                <p class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p>
            @endif

            <article class="bg-white rounded-xl p-6 sm:p-8 shadow-sm space-y-3">
                <span class="rounded bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-900">
                    {{ $topics[$thread->topic] ?? ucfirst($thread->topic) }}
                </span>
                <h1 class="text-2xl font-bold text-gray-900">{{ $thread->title }}</h1>
                <p class="text-xs text-gray-500">
                    Diposting oleh <strong class="text-gray-800">{{ $thread->author->name }}</strong> · {{ $thread->created_at->diffForHumans() }}
                </p>
                <div class="pt-3 border-t border-gray-100 text-sm text-gray-700 whitespace-pre-line leading-relaxed">
                    {{ $thread->body }}
                </div>
            </article>

            {{-- Daftar Balasan --}}
            <div class="space-y-3">
                <h3 class="font-semibold text-gray-800">{{ $thread->replies->count() }} Balasan</h3>
                @foreach ($thread->replies as $reply)
                    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
                            <strong class="text-gray-800">{{ $reply->author->name }}</strong>
                            <span>{{ $reply->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-gray-700 whitespace-pre-line">{{ $reply->body }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Form Tambah Balasan --}}
            <form method="POST" action="{{ route('forum.reply', $thread) }}" class="bg-white rounded-xl p-5 shadow-sm space-y-3">
                @csrf
                <x-input-label for="body" value="Tulis Balasan Anda (+10 XP)" />
                <textarea id="body" name="body" rows="3" required
                          placeholder="Bagikan pandangan, saran, atau jawaban Anda..."
                          class="block w-full rounded-md border-gray-300 text-sm shadow-sm"></textarea>
                <x-primary-button>Kirim Balasan</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>