<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacultyProfileRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FacultyProfileController extends Controller
{
    private const KEYS = [
        'hero_title',
        'hero_subtitle',
        'dean_welcome',
        'vision',
        'mission',
        'footer',
    ];

    public function edit(): View
    {
        $settings = SiteSetting::query()
            ->whereIn('key', self::KEYS)
            ->pluck('value', 'key');

        return view('admin.profile.edit', compact('settings'));
    }

    public function update(FacultyProfileRequest $request): RedirectResponse
    {
        foreach ($request->validated() as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()
            ->route('admin.profile.edit')
            ->with('status', 'Profil fakultas berhasil diperbarui.');
    }
}
