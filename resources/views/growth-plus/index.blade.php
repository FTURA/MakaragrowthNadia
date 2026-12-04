<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold">Growth+ — Paket Membership & Penukaran Poin</h2>
            <div class="flex items-center gap-2 text-xs font-semibold">
                <span class="rounded-full bg-amber-100 px-3 py-1 text-amber-900 uppercase">
                    Tier: {{ $profile->membership_tier ?? 'explorer' }}
                </span>
                <span class="rounded-full bg-blue-100 px-3 py-1 text-blue-900">
                    Saldo: {{ $profile->xp ?? 0 }} XP (Level {{ $profile->level ?? 1 }})
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 space-y-10">
            @if (session('status'))
                <p class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p>
            @endif

            @if ($errors->has('reward'))
                <p class="rounded-lg bg-red-100 px-4 py-3 text-sm text-red-800">{{ $errors->first('reward') }}</p>
            @endif

            {{-- Bagian 1: Paket Membership Berjenjang --}}
            <section class="space-y-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Pilih Paket Keanggotaan</h3>
                    <p class="text-sm text-gray-600">Tingkatkan keanggotaan untuk membuka Jalur Prioritas lamaran dan akses mentoring eksklusif.</p>
                </div>

                <div class="grid gap-6 md:grid-cols-3">
                    @foreach ($tiers as $key => $tier)
                        @php $isCurrent = ($profile->membership_tier ?? 'explorer') === $key; @endphp
                        <div class="bg-white rounded-xl p-6 shadow-sm border-2 {{ $isCurrent ? 'border-blue-950' : 'border-gray-100' }} flex flex-col justify-between space-y-5">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-lg font-bold text-gray-900">{{ $tier['name'] }}</h4>
                                    @if ($isCurrent)
                                        <span class="rounded-full bg-blue-950 px-2.5 py-0.5 text-xs font-semibold text-white">Aktif</span>
                                    @endif
                                </div>
                                <p class="text-2xl font-extrabold text-blue-950">{{ $tier['price'] }}</p>
                                <p class="text-xs text-gray-600">{{ $tier['tagline'] }}</p>

                                <ul class="pt-3 border-t border-gray-100 space-y-2 text-xs text-gray-700">
                                    @foreach ($tier['perks'] as $perk)
                                        <li class="flex items-start gap-2">
                                            <span class="text-green-600 font-bold">✓</span>
                                            <span>{{ $perk }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <form method="POST" action="{{ route('growth.upgrade') }}">
                                @csrf
                                <input type="hidden" name="tier" value="{{ $key }}">
                                <button type="submit" @disabled($isCurrent)
                                        class="w-full rounded-md py-2.5 text-xs font-semibold transition {{ $isCurrent ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-blue-950 text-white hover:bg-blue-900' }}">
                                    {{ $isCurrent ? 'Paket Saat Ini' : 'Pilih ' . $tier['name'] }}
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Bagian 2: Penukaran XP (Reward Store) --}}
            <section class="space-y-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Tukar Poin & XP</h3>
                    <p class="text-sm text-gray-600">Gunakan XP hasil aktivitas portofolio, lamaran, dan kontribusi forum Anda.</p>
                </div>

                <div class="grid gap-5 md:grid-cols-3">
                    @foreach ($rewards as $key => $reward)
                        @php $canAfford = ($profile->xp ?? 0) >= $reward['cost']; @endphp
                        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <span class="inline-block rounded bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-900">
                                    {{ $reward['cost'] }} XP
                                </span>
                                <h4 class="font-bold text-gray-900">{{ $reward['title'] }}</h4>
                                <p class="text-xs text-gray-600 leading-relaxed">{{ $reward['description'] }}</p>
                            </div>

                            <form method="POST" action="{{ route('growth.redeem') }}">
                                @csrf
                                <input type="hidden" name="reward_key" value="{{ $key }}">
                                <button type="submit" @disabled(! $canAfford)
                                        class="w-full rounded-md py-2 text-xs font-semibold {{ $canAfford ? 'bg-gray-900 text-white hover:bg-gray-700' : 'bg-gray-100 text-gray-400 cursor-not-allowed' }}">
                                    {{ $canAfford ? 'Tukarkan Sekarang' : 'XP Belum Cukup' }}
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Bagian 3: Riwayat Mutasi Poin --}}
            <section class="bg-white rounded-xl p-6 shadow-sm space-y-3">
                <h3 class="text-base font-bold text-gray-900">Riwayat Mutasi XP Terakhir</h3>
                @forelse ($transactions as $tx)
                    <div class="flex items-center justify-between border-b border-gray-100 pb-2 text-sm">
                        <div>
                            <p class="font-medium text-gray-800">{{ $tx->reason }}</p>
                            <p class="text-xs text-gray-400">{{ $tx->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="font-bold {{ $tx->points >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $tx->points >= 0 ? '+' . $tx->points : $tx->points }} XP
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-gray-500">Belum ada transaksi poin tercatat.</p>
                @endforelse
            </section>
        </div>
    </div>
</x-app-layout>