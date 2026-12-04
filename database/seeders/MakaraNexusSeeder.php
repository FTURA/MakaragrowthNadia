<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\Program;
use Illuminate\Database\Seeder;

class MakaraNexusSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            ['Pemula', 'pemula', 'Mulai perjalanan di MakaraGrowth', '🌱', 0],
            ['Aktif Belajar', 'aktif-belajar', 'Mencapai 100 XP', '📘', 100],
            ['Penjelajah', 'penjelajah', 'Mencapai 300 XP', '🧭', 300],
            ['Makara Pro', 'makara-pro', 'Mencapai 600 XP', '🏆', 600],
        ];
        foreach ($badges as [$name, $slug, $desc, $icon, $xp]) {
            Badge::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'description' => $desc, 'icon' => $icon, 'min_xp' => $xp,
            ]);
        }

        $programs = [
            ['Bootcamp Web Development', 'bootcamp', 'Sistem Informasi', ['web', 'programming']],
            ['Webinar Karier Data Analyst', 'webinar', 'Sistem Informasi', ['data', 'karier']],
            ['Kelas Dasar Machine Learning', 'kelas', 'Sistem Informasi', ['data', 'ai']],
            ['Workshop Startup Pitching', 'webinar', null, ['bisnis', 'startup']],
            ['Kelas Kepemimpinan Organisasi', 'kelas', null, ['kepemimpinan']],
        ];
        foreach ($programs as [$title, $type, $jurusan, $tags]) {
            Program::firstOrCreate(['title' => $title], [
                'type' => $type, 'jurusan' => $jurusan, 'tags' => $tags,
                'description' => 'Contoh program untuk pengujian rekomendasi.',
            ]);
        }
    }
}
