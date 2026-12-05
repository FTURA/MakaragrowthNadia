<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ForumThread;
use App\Models\MentoringSession;
use App\Models\Opportunity;
use App\Models\PointTransaction;
use App\Models\PortfolioItem;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $profile = $user->profile()->firstOrCreate(
            ['user_id' => $user->id],
            ['xp' => 0, 'level' => 1, 'membership_tier' => 'explorer']
        );

        $xp = $profile->xp ?? 0;
        $level = $profile->level ?? 1;
        $xpInCurrentLevel = $xp % 100;
        $xpToNextLevel = 100 - $xpInCurrentLevel;

        $levelTitle = match (true) {
            $level >= 8 => 'Future Leader',
            $level >= 5 => 'Rising Changemaker',
            $level >= 3 => 'Active Explorer',
            default     => 'Makara Starter',
        };

        $badgesCount = $user->badges()->count();
        $applicationsCount = Application::where('user_id', $user->id)->count();
        $verifiedPortfolioCount = PortfolioItem::where('user_id', $user->id)->where('status', 'verified')->count();
        $mentoringCount = MentoringSession::where('mentee_id', $user->id)->orWhere('mentor_id', $user->id)->count();
        $threadsCount = ForumThread::where('user_id', $user->id)->count();

        $recommendedOpportunities = Opportunity::where('is_active', true)->latest()->take(4)->get();
        $upcomingOpportunities = Opportunity::where('is_active', true)
            ->orderByRaw('deadline IS NULL, deadline ASC')
            ->take(3)
            ->get();

        $recentThreads = ForumThread::with('author')->latest()->take(3)->get();

        $pointsThisMonth = PointTransaction::where('user_id', $user->id)
            ->where('points', '>', 0)
            ->whereMonth('created_at', now()->month)
            ->sum('points');

        $journeySteps = [
            ['label' => 'Join',       'status' => 'completed', 'icon' => '✓'],
            ['label' => 'Profile',    'status' => ! empty($profile->jurusan) ? 'completed' : 'in_progress', 'icon' => '👤'],
            ['label' => 'Programs',   'status' => $applicationsCount > 0 ? 'completed' : 'in_progress', 'icon' => '💼'],
            ['label' => 'Badges',     'status' => $badgesCount > 0 ? 'completed' : 'not_started', 'icon' => '🏅'],
            ['label' => 'Community',  'status' => $threadsCount > 0 ? 'completed' : 'in_progress', 'icon' => '👥'],
            ['label' => 'Mentorship', 'status' => $mentoringCount > 0 ? 'completed' : 'not_started', 'icon' => '🎓'],
            ['label' => 'Career',     'status' => $verifiedPortfolioCount > 0 ? 'completed' : 'not_started', 'icon' => '📁'],
            ['label' => 'Give Back',  'status' => $user->hasRole('mentor') ? 'completed' : 'not_started', 'icon' => '💛'],
        ];

        return view('dashboard', [
            'user'                     => $user,
            'profile'                  => $profile,
            'xp'                       => $xp,
            'level'                    => $level,
            'levelTitle'               => $levelTitle,
            'xpInCurrentLevel'         => $xpInCurrentLevel,
            'xpToNextLevel'            => $xpToNextLevel,
            'badgesCount'              => $badgesCount,
            'applicationsCount'        => $applicationsCount,
            'verifiedPortfolioCount'   => $verifiedPortfolioCount,
            'mentoringCount'           => $mentoringCount,
            'pointsThisMonth'          => $pointsThisMonth,
            'recommendedOpportunities' => $recommendedOpportunities,
            'upcomingOpportunities'    => $upcomingOpportunities,
            'recentThreads'            => $recentThreads,
            'journeySteps'             => $journeySteps,
        ]);
    }
}