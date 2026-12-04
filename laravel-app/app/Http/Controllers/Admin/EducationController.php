<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEducationRequest;
use App\Models\Education;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Education::class);

        $educations = Education::query()->ordered()->get();

        return view('admin.educations.index', compact('educations'));
    }

    public function store(StoreEducationRequest $request): RedirectResponse
    {
        Gate::authorize('create', Education::class);
        Education::create($request->validated());

        return redirect()->route('admin.educations.index')->with('status', 'Education entry added.');
    }

    public function update(StoreEducationRequest $request, Education $education): RedirectResponse
    {
        Gate::authorize('update', $education);
        $education->update($request->validated());

        return redirect()->route('admin.educations.index')->with('status', 'Education entry updated.');
    }

    public function destroy(Education $education): RedirectResponse
    {
        Gate::authorize('delete', $education);
        $education->delete();

        return redirect()->route('admin.educations.index')->with('status', 'Education entry deleted.');
    }
}
