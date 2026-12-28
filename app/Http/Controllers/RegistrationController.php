<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\Webinar;
use App\Services\WebinarRegistrationService;
use Illuminate\Http\RedirectResponse;

class RegistrationController extends Controller
{
    public function store(
        RegistrationRequest $request,
        Webinar $webinar,
        WebinarRegistrationService $registrations
    ): RedirectResponse {
        $registrations->register($webinar, $request->validated());

        return redirect()
            ->route('webinars.show', $webinar)
            ->with('status', 'Pendaftaran berhasil. Data Anda telah tercatat.');
    }
}
