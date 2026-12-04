<?php

namespace App\Http\Controllers;

use App\Models\ForumReply;
use App\Models\ForumThread;
use App\Services\GrowthService;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    public const TOPICS = [
        'bisnis'       => 'Bisnis Rintisan & Kewirausahaan',
        'karier'       => 'Karier, Magang & CV',
        'kepemimpinan' => 'Kepemimpinan & Organisasi',
        'teknologi'    => 'Teknologi & Pengembangan Produk',
    ];

    public function index(Request $request)
    {
        $query = ForumThread::with('author')->withCount('replies')->latest();

        if ($request->filled('topic') && array_key_exists($request->topic, self::TOPICS)) {
            $query->where('topic', $request->topic);
        }

        return view('community.forum.index', [
            'threads' => $query->get(),
            'topics'  => self::TOPICS,
        ]);
    }

    public function store(Request $request, GrowthService $growth)
    {
        $data = $request->validate([
            'topic' => ['required', 'in:bisnis,karier,kepemimpinan,teknologi'],
            'title' => ['required', 'string', 'max:200'],
            'body'  => ['required', 'string', 'max:3000'],
        ]);

        $thread = ForumThread::create([
            'user_id' => $request->user()->id,
            'topic'   => $data['topic'],
            'title'   => $data['title'],
            'body'    => $data['body'],
        ]);

        // Hadiah +15 XP karena aktif berkontribusi di forum
        $growth->award($request->user(), 15, 'Membuat diskusi forum: ' . $thread->title);

        return redirect()->route('forum.show', $thread)
            ->with('status', 'Utas diskusi berhasil dipublikasikan (+15 XP)!');
    }

    public function show(ForumThread $thread)
    {
        $thread->load(['author', 'replies.author']);

        return view('community.forum.show', [
            'thread' => $thread,
            'topics' => self::TOPICS,
        ]);
    }

    public function reply(Request $request, ForumThread $thread, GrowthService $growth)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        ForumReply::create([
            'forum_thread_id' => $thread->id,
            'user_id'         => $request->user()->id,
            'body'            => $data['body'],
        ]);

        // Hadiah +10 XP untuk balasan konstruktif di forum
        $growth->award($request->user(), 10, 'Membalas diskusi: ' . $thread->title);

        return back()->with('status', 'Balasan terkirim (+10 XP)!');
    }
}