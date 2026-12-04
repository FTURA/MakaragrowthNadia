<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\PointTransaction;
use App\Models\Program;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class GrowthService
{
    // level => XP minimum
    public const LEVELS = [1 => 0, 2 => 100, 3 => 300, 4 => 600, 5 => 1000];

    public function award(User $user, int $points, string $reason): void
    {
        DB::transaction(function () use ($user, $points, $reason) {
            PointTransaction::create([
                'user_id' => $user->id,
                'points'  => $points,
                'reason'  => $reason,
            ]);

            $profile = $user->profile()->firstOrCreate([]);
            $profile->xp += $points;
            $profile->level = $this->levelFor($profile->xp);
            $profile->save();

            $earned = Badge::where('min_xp', '<=', $profile->xp)->pluck('id');
            $user->badges()->syncWithoutDetaching($earned);
        });
    }

    public function levelFor(int $xp): int
    {
        $level = 1;
        foreach (self::LEVELS as $lv => $min) {
            if ($xp >= $min) $level = $lv;
        }
        return $level;
    }

    // Progres menuju level berikutnya: [persen, XP target berikutnya]
    public function progress(int $xp, int $level): array
    {
        $current = self::LEVELS[$level];
        $next = self::LEVELS[$level + 1] ?? null;
        if ($next === null) return [100, null];
        return [(int) round(($xp - $current) / ($next - $current) * 100), $next];
    }

    // Rekomendasi rule-based: jurusan cocok (+3), tiap minat cocok (+2)
    public function recommend(User $user, int $limit = 6)
    {
        $profile = $user->profile()->firstOrCreate([]);
        $minat = collect($profile->minat ?? [])->map(fn ($m) => mb_strtolower($m));

        return Program::all()
            ->map(function ($p) use ($profile, $minat) {
                $score = 0;
                if ($p->jurusan && $p->jurusan === $profile->jurusan) $score += 3;
                $tags = collect($p->tags ?? [])->map(fn ($t) => mb_strtolower($t));
                $score += $tags->intersect($minat)->count() * 2;
                $p->score = $score;
                return $p;
            })
            ->where('score', '>', 0)
            ->sortByDesc('score')
            ->take($limit)
            ->values();
    }
}