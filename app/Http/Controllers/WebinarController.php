<?php

namespace App\Http\Controllers;

use App\Models\Webinar;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class WebinarController extends Controller
{
    public function index(Request $request): View
    {
        $selectedMonth = (string) $request->query('bulan', '');

        $monthOptions = Webinar::query()
            ->orderBy('starts_at')
            ->get(['starts_at'])
            ->pluck('starts_at')
            ->filter()
            ->map(fn ($date) => $date->format('Y-m'))
            ->unique()
            ->values()
            ->map(fn (string $value) => [
                'value' => $value,
                'label' => Carbon::createFromFormat('!Y-m', $value)
                    ->locale('id')
                    ->translatedFormat('F Y'),
            ]);

        $query = Webinar::query()
            ->withCount('registrations')
            ->orderBy('starts_at');

        if ($selectedMonth !== '' && $monthOptions->contains('value', $selectedMonth)) {
            $start = Carbon::createFromFormat('!Y-m-d', $selectedMonth.'-01')
                ->locale('id')
                ->startOfDay();
            $end = (clone $start)->endOfMonth()->endOfDay();

            $query->whereBetween('starts_at', [$start, $end]);
        } else {
            $selectedMonth = '';
        }

        $webinars = $query->paginate(6)->withQueryString();

        return view('webinars.index', compact('webinars', 'monthOptions', 'selectedMonth'));
    }

    public function show(Webinar $webinar): View
    {
        $registeredCount = $webinar->registrations()->count();
        $remaining = max(0, $webinar->quota - $registeredCount);
        $deadlinePassed = now()->greaterThan($webinar->registration_deadline);
        $quotaFull = $registeredCount >= $webinar->quota;
        $registrationOpen = ! $deadlinePassed && ! $quotaFull;

        return view('webinars.show', compact(
            'webinar',
            'registeredCount',
            'remaining',
            'deadlinePassed',
            'quotaFull',
            'registrationOpen'
        ));
    }
}
