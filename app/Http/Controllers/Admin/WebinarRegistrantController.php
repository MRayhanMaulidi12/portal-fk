<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Webinar;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WebinarRegistrantController extends Controller
{
    public function index(Webinar $webinar): View
    {
        $registrations = $webinar->registrations()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $registeredCount = $webinar->registrations()->count();

        return view('admin.webinars.registrants', compact('webinar', 'registrations', 'registeredCount'));
    }

    public function destroy(Webinar $webinar, Registration $registration): RedirectResponse
    {
        abort_unless((int) $registration->webinar_id === (int) $webinar->id, 404);

        $registration->delete();

        return back()->with('status', 'Data pendaftar berhasil dihapus.');
    }
}
