<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\Webinar;
use Illuminate\View\View;

class WebinarController extends Controller
{
    public function show(Webinar $webinar): View
    {
        $registeredCount = $webinar->registrations()->count();
        $remaining = max(0, $webinar->quota - $registeredCount);
        $deadlinePassed = now()->greaterThan($webinar->registration_deadline);
        $quotaFull = $registeredCount >= $webinar->quota;
        $registrationOpen = ! $deadlinePassed && ! $quotaFull;
        $footer = SiteSetting::query()->where('key', 'footer')->value('value');

        return view('webinars.show', compact(
            'webinar',
            'registeredCount',
            'remaining',
            'deadlinePassed',
            'quotaFull',
            'registrationOpen',
            'footer'
        ));
    }
}
