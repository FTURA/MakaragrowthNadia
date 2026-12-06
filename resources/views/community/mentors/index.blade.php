<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold">Pencocokan Mentor Alumni (ILUNI UI)</h2>
            <div class="flex items-center gap-2">
                @role('admin')
                    <a href="{{ route('admin.mentors.create') }}"
                       class="rounded-md bg-[#FACC15] px-3.5 py-2 text-xs font-bold text-gray-900 hover:brightness-95 shadow-xs transition">
                        + Tambah Mentor
                    </a>
                @endrole
                <a href="{{ route('forum.index') }}"
                   class="rounded-md border border-gray-300 bg-white px-3.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50">
                    Forum Diskusi
                </a>
                @hasanyrole('mentor|admin')
                    <a href="{{ route('mentors.profile.edit') }}"
                       class="rounded-md bg-blue-950 px-3.5 py-2 text-xs font-medium text-white hover:bg-blue-900">
                        Atur Profil Mentor Saya
                    </a>
                @endhasanyrole
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 space-y-8">
            @if (session('status'))
                <p class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p>
            @endif

            {{-- Pencarian Keahlian Mentor --}}
            <form method="GET" action="{{ route('mentors.index') }}"
                  class="bg-white rounded-xl p-4 shadow-sm flex flex-col sm:flex-row gap-3">
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari keahlian (Product Management, Konsultansi), perusahaan, atau nama mentor..."
                       class="flex-1 rounded-md border-gray-300 text-sm shadow-sm">
                <button type="submit"
                        class="rounded-md bg-gray-900 px-5 py-2 text-sm font-medium text-white hover:bg-gray-700">
                    Cari Mentor
                </button>
            </form>

            {{-- Daftar Mentor Tersedia --}}
            <div class="grid gap-6 md:grid-cols-2">
                @forelse ($mentors as $mentor)
                    @php $mp = $mentor->mentorProfile; @endphp
                    <article class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">{{ $mentor->name }}</h3>
                                    <p class="text-sm font-medium text-blue-900">
                                        {{ $mp->current_role }} · {{ $mp->company }}
                                    </p>
                                </div>
                                @if ($mp->alumni_batch)
                                    <span class="rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-semibold text-yellow-800">
                                        {{ $mp->alumni_batch }}
                                    </span>
                                @endif
                            </div>

                            <p class="text-xs text-gray-600">
                                <strong>Keahlian:</strong> {{ $mp->expertise }}
                            </p>

                            @if ($mp->bio)
                                <p class="text-sm text-gray-700 leading-relaxed">{{ $mp->bio }}</p>
                            @endif
                        </div>

                        {{-- Form Ajukan Sesi Konsultasi --}}
                        @if ($mentor->id !== auth()->id())
                            <form method="POST" action="{{ route('mentors.book', $mentor) }}"
                                  class="pt-4 border-t border-gray-100 space-y-2.5">
                                @csrf
                                <p class="text-xs font-semibold text-gray-800">Ajukan Sesi Bimbingan (+20 XP)</p>
                                <input type="text" name="topic" required
                                       placeholder="Topik bimbingan (misal: Review CV & Mock Interview PM)"
                                       class="block w-full rounded-md border-gray-300 text-xs shadow-sm">
                                <div class="grid gap-2 sm:grid-cols-2">
                                    <input type="datetime-local" name="scheduled_at" required
                                           class="rounded-md border-gray-300 text-xs shadow-sm">
                                    <input type="text" name="notes" placeholder="Catatan singkat (opsional)"
                                           class="rounded-md border-gray-300 text-xs shadow-sm">
                                </div>
                                <button type="submit"
                                        class="w-full rounded-md bg-blue-950 py-2 text-xs font-medium text-white hover:bg-blue-900">
                                    Ajukan Jadwal Konsultasi
                                </button>
                            </form>
                        @endif
                    </article>
                @empty
                    <div class="md:col-span-2 bg-white rounded-xl p-8 text-center shadow-sm">
                        <p class="text-sm text-gray-500">Belum ada mentor yang sesuai pencarian Anda.</p>
                    </div>
                @endforelse
            </div>

            {{-- Jadwal & Riwayat Sesi Mentoring Saya --}}
            <div class="bg-white rounded-xl p-6 shadow-sm space-y-4">
                <h3 class="text-lg font-bold text-gray-900">Jadwal & Riwayat Sesi Mentoring Saya</h3>

                @forelse ($mySessions as $session)
                    <div class="border border-gray-100 rounded-lg p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-900">{{ $session->topic }}</span>
                                <span class="rounded bg-gray-100 px-2 py-0.5 text-xs uppercase font-semibold text-gray-700">
                                    {{ $session->status }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500">
                                Mentor: <strong>{{ $session->mentor->name }}</strong> ·
                                Mentee: <strong>{{ $session->mentee->name }}</strong> ·
                                Jadwal: {{ $session->scheduled_at?->translatedFormat('d M Y, H:i') }} WIB
                            </p>
                            @if ($session->meeting_link)
                                <a href="{{ $session->meeting_link }}" target="_blank"
                                   class="inline-block text-xs font-semibold text-blue-700 underline">
                                    Gabung Ruang Pertemuan →
                                </a>
                            @endif
                        </div>

                        {{-- Panel Persetujuan Khusus Mentor / Admin --}}
                        @if (auth()->id() === $session->mentor_id || auth()->user()->hasRole('admin'))
                            <form method="POST" action="{{ route('mentors.sessions.update', $session) }}"
                                  class="flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="rounded-md border-gray-300 text-xs">
                                    <option value="pending"   @selected($session->status === 'pending')>Pending</option>
                                    <option value="approved"  @selected($session->status === 'approved')>Setujui</option>
                                    <option value="completed" @selected($session->status === 'completed')>Selesai</option>
                                    <option value="rejected"  @selected($session->status === 'rejected')>Tolak</option>
                                </select>
                                <input type="url" name="meeting_link" value="{{ $session->meeting_link }}"
                                       placeholder="https://meet.google.com/..."
                                       class="rounded-md border-gray-300 text-xs">
                                <button type="submit"
                                        class="rounded-md bg-gray-900 px-3 py-1.5 text-xs text-white hover:bg-gray-700">
                                    Simpan
                                </button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada sesi mentoring terjadwal.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>