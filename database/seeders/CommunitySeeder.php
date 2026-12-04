<?php

namespace Database\Seeders;

use App\Models\ForumThread;
use App\Models\MentorProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CommunitySeeder extends Seeder
{
    public function run(): void
    {
        $mentors = [
            [
                'name'         => 'Raka Pratama, S.Kom.',
                'email'        => 'raka.mentor@makaragrowth.test',
                'current_role' => 'Senior Product Manager',
                'company'      => 'PT GoTo Gojek Tokopedia',
                'alumni_batch' => 'ILUNI Fasilkom UI 2018',
                'expertise'    => 'Product Management, Karier Tech, Review CV & Portofolio',
                'bio'          => 'Berpengalaman 6 tahun membangun produk digital skala nasional. Siap membantu mahasiswa UI menyiapkan karier di bidang Product & Tech.',
            ],
            [
                'name'         => 'Nadia Larasati, S.E.',
                'email'        => 'nadia.mentor@makaragrowth.test',
                'current_role' => 'Management Consultant',
                'company'      => 'McKinsey & Company Indonesia',
                'alumni_batch' => 'ILUNI FEB UI 2019',
                'expertise'    => 'Business Case Competition, Strategi Bisnis, Konsultansi',
                'bio'          => 'Alumni FEB UI dan mantan finalis kompetisi bisnis internasional. Terbuka untuk bedah kasus bisnis dan persiapan interview.',
            ],
        ];

        foreach ($mentors as $m) {
            $user = User::firstOrCreate(
                ['email' => $m['email']],
                [
                    'name'     => $m['name'],
                    'password' => Hash::make('password123'),
                ]
            );
            $user->assignRole('mentor');

            MentorProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'current_role' => $m['current_role'],
                    'company'      => $m['company'],
                    'alumni_batch' => $m['alumni_batch'],
                    'expertise'    => $m['expertise'],
                    'bio'          => $m['bio'],
                    'is_available' => true,
                ]
            );
        }

        $author = User::first();
        if ($author) {
            ForumThread::firstOrCreate(
                ['title' => 'Tips Mempersiapkan Portofolio Sebelum Melamar Magang Pertama'],
                [
                    'user_id' => $author->id,
                    'topic'   => 'karier',
                    'body'    => 'Halo teman-teman Jakun! Bagi yang sudah lolos magang atau mengikuti bootcamp, proyek seperti apa yang paling menarik perhatian HR saat meninjau portofolio mahasiswa?',
                ]
            );
        }
    }
}
