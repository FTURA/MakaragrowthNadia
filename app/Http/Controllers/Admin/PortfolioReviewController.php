<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioItem;
use App\Services\GrowthService;
use Illuminate\Support\Str;

class PortfolioReviewController extends Controller
{
    public function index()
    {
        $items = PortfolioItem::with('user')
            ->where('status', 'pending')
            ->oldest()
            ->get();

        return view('admin.portfolio.index', compact('items'));
    }

    public function approve(PortfolioItem $item, GrowthService $growth)
    {
        abort_unless($item->status === 'pending', 409, 'Item sudah diproses.');

        $item->update([
            'status'            => 'verified',
            'verification_code' => (string) Str::uuid(),
            'verified_at'       => now(),
        ]);

        $growth->award($item->user, 50, 'Portofolio terverifikasi: ' . $item->title);

        return back()->with('status', 'Item disetujui dan +50 XP diberikan.');
    }

    public function reject(PortfolioItem $item)
    {
        abort_unless($item->status === 'pending', 409, 'Item sudah diproses.');

        $item->update(['status' => 'rejected']);

        return back()->with('status', 'Item ditolak.');
    }
}