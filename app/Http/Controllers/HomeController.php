<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\Webinar;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::query()
            ->whereIn('key', ['hero_title', 'hero_subtitle', 'dean_welcome'])
            ->pluck('value', 'key');

        $news = News::query()
            ->published()
            ->latest('published_at')
            ->latest('id')
            ->limit(3)
            ->get();

        $announcements = Announcement::query()
            ->published()
            ->latest('published_at')
            ->latest('id')
            ->limit(3)
            ->get();

        $webinars = Webinar::query()
            ->withCount('registrations')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->limit(2)
            ->get();

        return view('home', compact('settings', 'news', 'announcements', 'webinars'));
    }
}
