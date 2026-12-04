<?php

namespace App\Http\Controllers;

use App\Models\PointTransaction;
use App\Services\GrowthService;
use Illuminate\Http\Request;

class AcademicProfileController extends Controller
{
    public const JURUSAN = [
        'Sistem Informasi',
        'Teknik Informatika',
        'Teknik Industri',
        'Manajemen',
        'Akuntansi',
        'Lainnya',
    ];

    public function edit(Request $request)
    {
        return view('profile.academic', [
            'profile' => $request->user()->profile()->firstOrCreate([]),
            'jurusanList' => self::JURUSAN,
        ]);
    }

    public function update(Request $request, GrowthService $growth)
    {
        $data = $request->validate([
            'nim'      => ['nullable', 'string', 'max:20'],
            'jurusan'  => ['required', 'in:' . implode(',', self::JURUSAN)],
            'angkatan' => ['nullable', 'integer', 'between:2000,' . now()->year],
            'minat'    => ['nullable', 'string', 'max:200'],
        ]);

        // "Data, Web, Bisnis" -> ['data', 'web', 'bisnis']
        $minat = collect(explode(',', $data['minat'] ?? ''))
            ->map(fn ($m) => mb_strtolower(trim($m)))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $user = $request->user();
        $user->profile()->updateOrCreate([], [
            'nim'      => $data['nim'] ?? null,
            'jurusan'  => $data['jurusan'],
            'angkatan' => $data['angkatan'] ?? null,
            'minat'    => $minat,
        ]);

        // Bonus XP sekali saja untuk profil yang lengkap
        $already = PointTransaction::where('user_id', $user->id)
            ->where('reason', 'Melengkapi profil')->exists();

        if (! $already && $minat) {
            $growth->award($user, 20, 'Melengkapi profil');
        }

        return redirect()->route('dashboard')->with('status', 'Profil akademik disimpan.');
    }
}