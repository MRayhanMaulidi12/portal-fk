<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WebinarRequest;
use App\Models\Webinar;
use App\Services\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WebinarController extends Controller
{
    public function __construct(private readonly ImageStorage $images) {}

    public function index(): View
    {
        $webinars = Webinar::query()
            ->withCount('registrations')
            ->latest('starts_at')
            ->paginate(10);

        return view('admin.webinars.index', compact('webinars'));
    }

    public function create(): View
    {
        return view('admin.webinars.create');
    }

    public function store(WebinarRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('poster')) {
            $data['poster'] = $this->images->store($request->file('poster'), 'webinars');
        }

        Webinar::create($data);

        return redirect()
            ->route('admin.webinars.index')
            ->with('status', 'Webinar berhasil ditambahkan.');
    }

    public function edit(Webinar $webinar): View
    {
        return view('admin.webinars.edit', compact('webinar'));
    }

    public function update(WebinarRequest $request, Webinar $webinar): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('poster')) {
            $data['poster'] = $this->images->replace($webinar->poster, $request->file('poster'), 'webinars');
        }

        $webinar->update($data);

        return redirect()
            ->route('admin.webinars.index')
            ->with('status', 'Webinar berhasil diperbarui.');
    }

    public function destroy(Webinar $webinar): RedirectResponse
    {
        $this->images->delete($webinar->poster);
        $webinar->delete();

        return redirect()
            ->route('admin.webinars.index')
            ->with('status', 'Webinar berhasil dihapus.');
    }
}
