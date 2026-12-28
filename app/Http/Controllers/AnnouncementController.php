<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::query()
            ->published()
            ->latest('published_at')
            ->latest('id')
            ->paginate(6);

        return view('announcements.index', compact('announcements'));
    }

    public function show(Announcement $announcement): View
    {
        abort_if($announcement->published_at === null || $announcement->published_at->isFuture(), 404);

        $related = Announcement::query()
            ->published()
            ->whereKeyNot($announcement->getKey())
            ->latest('published_at')
            ->latest('id')
            ->limit(3)
            ->get();

        return view('announcements.show', compact('announcement', 'related'));
    }
}
