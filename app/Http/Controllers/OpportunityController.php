<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Opportunity;
use App\Services\GrowthService;
use Illuminate\Http\Request;

class OpportunityController extends Controller
{
    public const CATEGORIES = [
        'magang'   => 'Magang',
        'beasiswa' => 'Beasiswa',
        'lomba'    => 'Perlombaan Bisnis',
        'sukarela' => 'Kegiatan Sukarela',
    ];

    public function index(Request $request)
    {
        $query = Opportunity::where('is_active', true)->latest();

        if ($request->filled('category') && array_key_exists($request->category, self::CATEGORIES)) {
            $query->where('category', $request->category);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('organization', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return view('opportunities.index', [
            'opportunities' => $query->get(),
            'categories'    => self::CATEGORIES,
        ]);
    }

    public function show(Request $request, Opportunity $opportunity)
    {
        $user = $request->user();
        $existingApplication = $user
            ? Application::where('opportunity_id', $opportunity->id)->where('user_id', $user->id)->first()
            : null;

        return view('opportunities.show', [
            'opportunity'         => $opportunity,
            'categories'          => self::CATEGORIES,
            'existingApplication' => $existingApplication,
            'isEligiblePriority'  => $user ? $this->checkPriorityEligibility($user) : false,
        ]);
    }

    public function apply(Request $request, Opportunity $opportunity, GrowthService $growth)
    {
        abort_unless($opportunity->is_active, 404, 'Peluang sudah ditutup.');

        $user = $request->user();
        $alreadyApplied = Application::where('opportunity_id', $opportunity->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyApplied) {
            return back()->with('status', 'Anda sudah mengirimkan lamaran untuk peluang ini.');
        }

        $data = $request->validate([
            'cover_note' => ['required', 'string', 'max:1500'],
        ]);

        $isPriority = $this->checkPriorityEligibility($user);

        Application::create([
            'opportunity_id' => $opportunity->id,
            'user_id'        => $user->id,
            'cover_note'     => $data['cover_note'],
            'is_priority'    => $isPriority,
            'status'         => 'submitted',
        ]);

        // Hadiah +30 XP saat aktif melamar peluang
        $growth->award($user, 30, 'Melamar peluang: ' . $opportunity->title);

        $msg = $isPriority
            ? 'Lamaran terkirim melalui JALUR PRIORITAS (+30 XP)!'
            : 'Lamaran berhasil dikirim (+30 XP)!';

        return redirect()->route('applications.index')->with('status', $msg);
    }

    public function myApplications(Request $request)
    {
        $applications = Application::with('opportunity')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('opportunities.applications', [
            'applications' => $applications,
            'categories'   => self::CATEGORIES,
        ]);
    }

    /**
     * Syarat Jalur Prioritas:
     * Member Pro/Elite ATAU memiliki minimal 1 portofolio terverifikasi / Level >= 2.
     */
    private function checkPriorityEligibility($user): bool
    {
        $profile = $user->profile;
        $isPaidMember = in_array($profile?->membership_tier, ['pro', 'elite'], true);
        $hasVerifiedPortfolio = $user->portfolioItems()->where('status', 'verified')->exists();
        $isHighLevel = ($profile?->level ?? 1) >= 2;

        return $isPaidMember || $hasVerifiedPortfolio || $isHighLevel;
    }
}