<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\View\View;

class PageController extends Controller
{
    public function visionMission(): View
    {
        $settings = SiteSetting::query()
            ->whereIn('key', ['vision', 'mission'])
            ->pluck('value', 'key');

        return view('pages.visi-misi', compact('settings'));
    }
}
