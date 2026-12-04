<?php

namespace App\Http\Controllers;

use App\Models\PointTransaction;
use App\Services\GrowthService;
use Illuminate\Http\Request;

class GrowthPlusController extends Controller
{
    public const TIERS = [
        'explorer' => [
            'name'     => 'Makara Explorer',
            'price'    => 'Gratis',
            'bonus_xp' => 0,
            'tagline'  => 'Fondasi eksplorasi karier dan portofolio mahasiswa UI.',
            'perks'    => [
                'Dasbor perkembangan Makara Nexus & XP',
                'Verifikasi sertifikat & portofolio digital',
                'Akses penuh Katalog Peluang & Forum Komunitas',
            ],
        ],
        'pro' => [
            'name'     => 'Makara Pro',
            'price'    => 'Rp 29.000 / bulan',
            'bonus_xp' => 100,
            'tagline'  => 'Percepat peluang lolos magang dengan Jalur Prioritas.',
            'perks'    => [
                'Semua fitur Makara Explorer',
                'Jalur Prioritas otomatis pada setiap lamaran magang/beasiswa',
                'Prioritas penjadwalan sesi mentoring alumni',
                'Bonus instan +100 XP saat aktivasi',
            ],
        ],
        'elite' => [
            'name'     => 'Makara Elite',
            'price'    => 'Rp 59.000 / bulan',
            'bonus_xp' => 250,
            'tagline'  => 'Pendampingan intensif menuju karier top-tier.',
            'perks'    => [
                'Semua fitur Makara Pro',
                'Sorotan profil unggulan di Direktori Talenta Mitra Perusahaan',
                'Akses kelas persiapan karier & bedah kasus eksklusif',
                'Bonus instan +250 XP saat aktivasi',
            ],
        ],
    ];

    public const REWARDS = [
        'pro_trial' => [
            'title'       => 'Voucher Makara Pro (30 Hari)',
            'cost'        => 150,
            'description' => 'Tukarkan 150 XP untuk mengaktifkan status Makara Pro dan fasilitas Jalur Prioritas selama 30 hari.',
        ],
        'cv_review' => [
            'title'       => 'Token Bedah CV & Portofolio Prioritas',
            'cost'        => 80,
            'description' => 'Dapatkan sesi ulasan mendalam CV/LinkedIn dari tim mentor alumni.',
        ],
        'merch_kit' => [
            'title'       => 'MakaraGrowth Exclusive Digital Badge & Kit',
            'cost'        => 50,
            'description' => 'Tanda kehormatan mahasiswa aktif yang tampil di profil talenta Anda.',
        ],
    ];

    public function index(Request $request)
    {
        $user = $request->user();
        $profile = $user->profile()->firstOrCreate(
            ['user_id' => $user->id],
            ['xp' => 0, 'level' => 1, 'membership_tier' => 'explorer']
        );

        $transactions = PointTransaction::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        return view('growth-plus.index', [
            'profile'      => $profile,
            'tiers'        => self::TIERS,
            'rewards'      => self::REWARDS,
            'transactions' => $transactions,
        ]);
    }

    /**
     * Simulasi Aktivasi / Upgrade Paket Membership (MVP Demo)
     */
    public function upgrade(Request $request, GrowthService $growth)
    {
        $data = $request->validate([
            'tier' => ['required', 'in:explorer,pro,elite'],
        ]);

        $user = $request->user();
        $profile = $user->profile()->firstOrCreate(['user_id' => $user->id]);

        if ($profile->membership_tier === $data['tier']) {
            return back()->with('status', 'Anda sudah berada pada paket ' . self::TIERS[$data['tier']]['name'] . '.');
        }

        $profile->update(['membership_tier' => $data['tier']]);

        $bonus = self::TIERS[$data['tier']]['bonus_xp'];
        if ($bonus > 0) {
            $growth->award($user, $bonus, 'Aktivasi paket ' . self::TIERS[$data['tier']]['name']);
        }

        return back()->with('status', 'Paket keanggotaan berhasil diperbarui ke ' . self::TIERS[$data['tier']]['name'] . '!');
    }

    /**
     * Penukaran XP / Poin ke Reward
     */
    public function redeem(Request $request)
    {
        $data = $request->validate([
            'reward_key' => ['required', 'in:pro_trial,cv_review,merch_kit'],
        ]);

        $reward = self::REWARDS[$data['reward_key']];
        $user = $request->user();
        $profile = $user->profile;

        if (! $profile || $profile->xp < $reward['cost']) {
            return back()->withErrors(['reward' => 'XP Anda belum mencukupi untuk menukarkan reward ini.']);
        }

        $newXp = $profile->xp - $reward['cost'];
        $newLevel = max(1, intdiv($newXp, 100) + 1);

        $updates = [
            'xp'    => $newXp,
            'level' => $newLevel,
        ];

        // Jika menukar voucher Pro Trial, otomatis aktifkan tier 'pro'
        if ($data['reward_key'] === 'pro_trial' && $profile->membership_tier === 'explorer') {
            $updates['membership_tier'] = 'pro';
        }

        $profile->update($updates);

        PointTransaction::create([
            'user_id' => $user->id,
            'points'  => -$reward['cost'],
            'reason'  => 'Penukaran Reward: ' . $reward['title'],
        ]);

        return back()->with('status', 'Berhasil menukarkan ' . $reward['cost'] . ' XP untuk "' . $reward['title'] . '"!');
    }
}