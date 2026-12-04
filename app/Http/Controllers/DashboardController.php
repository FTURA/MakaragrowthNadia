<?php

namespace App\Http\Controllers;

use App\Services\GrowthService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, GrowthService $growth)
    {
        $user = $request->user();
        $profile = $user->profile()->firstOrCreate([]);
        [$percent, $nextXp] = $growth->progress($profile->xp, $profile->level);

        return view('dashboard', [
            'profile'         => $profile,
            'percent'         => $percent,
            'nextXp'          => $nextXp,
            'badges'          => $user->badges()->orderByPivot('earned_at', 'desc')->get(),
            'portfolio'       => $user->portfolioItems()->latest()->take(5)->get(),
            'recommendations' => $growth->recommend($user),
            'history'         => $user->pointTransactions()->latest()->take(5)->get(),
        ]);
    }
}