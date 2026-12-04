<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCertificationRequest;
use App\Models\Certification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CertificationController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Certification::class);

        $certifications = Certification::query()->ordered()->get();

        return view('admin.certifications.index', compact('certifications'));
    }

    public function store(StoreCertificationRequest $request): RedirectResponse
    {
        Gate::authorize('create', Certification::class);
        Certification::create($request->validated());

        return redirect()->route('admin.certifications.index')->with('status', 'Certification added.');
    }

    public function update(StoreCertificationRequest $request, Certification $certification): RedirectResponse
    {
        Gate::authorize('update', $certification);
        $certification->update($request->validated());

        return redirect()->route('admin.certifications.index')->with('status', 'Certification updated.');
    }

    public function destroy(Certification $certification): RedirectResponse
    {
        Gate::authorize('delete', $certification);
        $certification->delete();

        return redirect()->route('admin.certifications.index')->with('status', 'Certification deleted.');
    }
}
