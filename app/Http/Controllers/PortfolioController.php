<?php

namespace App\Http\Controllers;

use App\Models\PortfolioItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public const TYPES = [
        'pelatihan'   => 'Pelatihan',
        'proyek'      => 'Proyek kelompok',
        'sertifikat'  => 'Sertifikat',
    ];

    public function index(Request $request)
    {
        return view('portfolio.index', [
            'items' => $request->user()->portfolioItems()->latest()->get(),
            'types' => self::TYPES,
        ]);
    }

    public function create()
    {
        return view('portfolio.create', ['types' => self::TYPES]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'         => ['required', 'in:' . implode(',', array_keys(self::TYPES))],
            'title'        => ['required', 'string', 'max:150'],
            'issuer'       => ['nullable', 'string', 'max:150'],
            'description'  => ['nullable', 'string', 'max:1000'],
            'completed_at' => ['nullable', 'date', 'before_or_equal:today'],
            'file'         => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $path = $request->hasFile('file')
            ? $request->file('file')->store('portfolio', 'public')
            : null;

        $request->user()->portfolioItems()->create([
            'type'         => $data['type'],
            'title'        => $data['title'],
            'issuer'       => $data['issuer'] ?? null,
            'description'  => $data['description'] ?? null,
            'completed_at' => $data['completed_at'] ?? null,
            'file_path'    => $path,
            'status'       => 'pending',
        ]);

        return redirect()->route('portfolio.index')
            ->with('status', 'Portofolio ditambahkan dan menunggu verifikasi.');
    }

    public function destroy(Request $request, PortfolioItem $item)
    {
        abort_if($item->user_id !== $request->user()->id, 403);
        abort_if($item->status === 'verified', 403, 'Item terverifikasi tidak bisa dihapus.');

        if ($item->file_path) {
            Storage::disk('public')->delete($item->file_path);
        }
        $item->delete();

        return redirect()->route('portfolio.index')->with('status', 'Item dihapus.');
    }
}