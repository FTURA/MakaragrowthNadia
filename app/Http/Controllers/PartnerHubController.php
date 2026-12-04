<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Http\Request;

class PartnerHubController extends Controller
{
    /**
     * Direktori Talenta UI (hanya menampilkan mahasiswa yang sudah melengkapi profil/memiliki portofolio terverifikasi)
     */
    public function talents(Request $request)
    {
        $query = User::role('mahasiswa')
            ->with(['profile', 'portfolioItems' => fn ($q) => $q->where('status', 'verified')])
            ->whereHas('profile');

        if ($request->filled('jurusan')) {
            $query->whereHas('profile', fn ($q) => $q->where('jurusan', 'like', '%' . $request->jurusan . '%'));
        }

        if ($request->filled('min_xp')) {
            $query->whereHas('profile', fn ($q) => $q->where('xp', '>=', (int) $request->min_xp));
        }

        $talents = $query->get()->sortByDesc(fn ($u) => $u->profile?->xp ?? 0);

        return view('partner.talents', compact('talents'));
    }

    /**
     * Form buka pendaftaran rekrutmen / proyek industri baru
     */
    public function createOpportunity()
    {
        return view('partner.opportunities.create', [
            'categories' => OpportunityController::CATEGORIES,
        ]);
    }

    /**
     * Simpan peluang rekrutmen baru ke Katalog Kesempatan
     */
    public function storeOpportunity(Request $request)
    {
        $data = $request->validate([
            'category'     => ['required', 'in:magang,beasiswa,lomba,sukarela'],
            'title'        => ['required', 'string', 'max:255'],
            'organization' => ['required', 'string', 'max:255'],
            'location'     => ['nullable', 'string', 'max:150'],
            'description'  => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'deadline'     => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        $data['user_id'] = $request->user()->id;
        $data['is_active'] = true;

        Opportunity::create($data);

        return redirect()->route('partner.applications')
            ->with('status', 'Lowongan / peluang berhasil dipublikasikan ke Katalog Kesempatan!');
    }

    /**
     * Panel Peninjauan Berkas Lamaran (mengurutkan Jalur Prioritas di paling atas)
     */
    public function applications(Request $request)
    {
        $user = $request->user();

        $query = Application::with(['user.profile', 'user.portfolioItems', 'opportunity'])
            ->orderByDesc('is_priority') // Pelamar Jalur Prioritas otomatis muncul paling atas
            ->latest();

        // Jika bukan admin, hanya tampilkan pelamar untuk lowongan milik perusahaan tersebut
        if (! $user->hasRole('admin')) {
            $query->whereHas('opportunity', fn ($q) => $q->where('user_id', $user->id));
        }

        return view('partner.applications', [
            'applications' => $query->get(),
        ]);
    }

    /**
     * Perbarui status lamaran & beri catatan reviewer
     */
    public function updateApplicationStatus(Request $request, Application $application)
    {
        $user = $request->user();
        abort_unless(
            $user->hasRole('admin') || $application->opportunity->user_id === $user->id,
            403
        );

        $data = $request->validate([
            'status'         => ['required', 'in:submitted,reviewing,accepted,rejected'],
            'reviewer_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $application->update($data);

        return back()->with('status', 'Status lamaran ' . $application->user->name . ' diperbarui.');
    }
}