<?php

namespace App\Http\Controllers;

use App\Models\MentorProfile;
use App\Models\MentoringSession;
use App\Models\User;
use App\Services\GrowthService;
use Illuminate\Http\Request;

class MentorshipController extends Controller
{
    /**
     * Direktori & Pencocokan Mentor Alumni
     */
    public function index(Request $request)
    {
        $query = User::role('mentor')
            ->with('mentorProfile')
            ->whereHas('mentorProfile', fn ($q) => $q->where('is_available', true));

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('mentorProfile', function ($mp) use ($search) {
                      $mp->where('expertise', 'like', "%{$search}%")
                         ->orWhere('company', 'like', "%{$search}%")
                         ->orWhere('current_role', 'like', "%{$search}%");
                  });
            });
        }

        $mySessions = MentoringSession::with(['mentor.mentorProfile', 'mentee'])
            ->where(function ($q) use ($request) {
                $uid = $request->user()->id;
                $q->where('mentee_id', $uid)->orWhere('mentor_id', $uid);
            })
            ->latest()
            ->get();

        return view('community.mentors.index', [
            'mentors'    => $query->get(),
            'mySessions' => $mySessions,
        ]);
    }

    /**
     * Mahasiswa mengajukan sesi bimbingan karier / konsultasi privat
     */
    public function book(Request $request, User $mentor, GrowthService $growth)
    {
        abort_unless($mentor->hasRole('mentor'), 404);
        abort_if($mentor->id === $request->user()->id, 403, 'Tidak dapat mengajukan mentoring ke diri sendiri.');

        $data = $request->validate([
            'topic'        => ['required', 'string', 'max:200'],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'notes'        => ['nullable', 'string', 'max:1000'],
        ]);

        MentoringSession::create([
            'mentor_id'    => $mentor->id,
            'mentee_id'    => $request->user()->id,
            'topic'        => $data['topic'],
            'scheduled_at' => $data['scheduled_at'],
            'notes'        => $data['notes'] ?? null,
            'status'       => 'pending',
        ]);

        // Hadiah +20 XP saat aktif menjadwalkan bimbingan mentor
        $growth->award($request->user(), 20, 'Mengajukan mentoring dengan ' . $mentor->name);

        return back()->with('status', 'Permintaan sesi mentoring terkirim ke ' . $mentor->name . ' (+20 XP)!');
    }

    /**
     * Mentor / Admin menyetujui atau menolak sesi & menambahkan link Google Meet/Zoom
     */
    public function updateSession(Request $request, MentoringSession $session)
    {
        $user = $request->user();
        abort_unless($user->hasRole('admin') || $session->mentor_id === $user->id, 403);

        $data = $request->validate([
            'status'       => ['required', 'in:pending,approved,completed,rejected'],
            'meeting_link' => ['nullable', 'url', 'max:255'],
        ]);

        $session->update($data);

        return back()->with('status', 'Status sesi mentoring diperbarui.');
    }

    /**
     * Form bagi akun Mentor/Kontributor untuk memperbarui profil mentoring mereka
     */
    public function editProfile(Request $request)
    {
        $profile = MentorProfile::firstOrNew(['user_id' => $request->user()->id]);
        return view('community.mentors.edit-profile', compact('profile'));
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'current_role' => ['required', 'string', 'max:150'],
            'company'      => ['required', 'string', 'max:150'],
            'alumni_batch' => ['nullable', 'string', 'max:100'],
            'expertise'    => ['required', 'string', 'max:255'],
            'bio'          => ['nullable', 'string', 'max:1000'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $data['is_available'] = $request->boolean('is_available');

        MentorProfile::updateOrCreate(
            ['user_id' => $request->user()->id],
            $data
        );

        return redirect()->route('mentors.index')->with('status', 'Profil Mentor berhasil diperbarui.');
    }
}