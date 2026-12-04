<?php

namespace Database\Seeders;

use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Database\Seeder;

class OpportunitySeeder extends Seeder
{
    public function run(): void
    {
        $poster = User::first();
        if (! $poster) return;

        $items = [
            [
                'category'     => 'magang',
                'title'        => 'Product Management Intern',
                'organization' => 'PT Tokopedia Nusantara',
                'location'     => 'Jakarta / Hybrid',
                'description'  => 'Membantu riset pengguna, penyusunan PRD, dan koordinasi sprint bersama tim engineering.',
                'requirements' => 'Mahasiswa aktif minimal semester 5, memiliki portofolio proyek digital.',
                'deadline'     => now()->addDays(21),
            ],
            [
                'category'     => 'beasiswa',
                'title'        => 'Beasiswa Unggulan Makara 2027',
                'organization' => 'Ikatan Alumni UI',
                'location'     => 'Depok',
                'description'  => 'Bantuan biaya pendidikan dan pendampingan karier intensif selama 2 semester.',
                'requirements' => 'IPK minimal 3.30, aktif berorganisasi atau memiliki pencapaian terverifikasi.',
                'deadline'     => now()->addDays(30),
            ],
            [
                'category'     => 'lomba',
                'title'        => 'National Business Case Competition',
                'organization' => 'FEB UI Student Board',
                'location'     => 'Nasional (Online & Final Depok)',
                'description'  => 'Kompetisi pemecahan studi kasus bisnis nyata dari mitra industri nasional.',
                'requirements' => 'Tim terdiri dari 3 mahasiswa S1 dari universitas yang sama.',
                'deadline'     => now()->addDays(14),
            ],
            [
                'category'     => 'sukarela',
                'title'        => 'Relawan Pengajar Literasi Digital Desa',
                'organization' => 'UI Mengabdi',
                'location'     => 'Jawa Barat',
                'description'  => 'Program pengabdian masyarakat mengajarkan keterampilan digital dasar untuk UMKM.',
                'requirements' => 'Bersedia mengikuti pembekalan akhir pekan.',
                'deadline'     => now()->addDays(10),
            ],
        ];

        foreach ($items as $item) {
            Opportunity::firstOrCreate(
                ['title' => $item['title']],
                array_merge($item, ['user_id' => $poster->id, 'is_active' => true])
            );
        }
    }
}