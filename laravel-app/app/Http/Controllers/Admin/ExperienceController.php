<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreExperienceRequest;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Experience::class);

        $experiences = Experience::query()->ordered()->get();

        return view('admin.experiences.index', compact('experiences'));
    }

    public function store(StoreExperienceRequest $request): RedirectResponse
    {
        Gate::authorize('create', Experience::class);

        $data = $request->validated();
        $data['is_current'] = $request->boolean('is_current');
        if ($data['is_current']) {
            $data['end_date'] = null;
        }

        Experience::create($data);

        return redirect()->route('admin.experiences.index')->with('status', 'Experience entry added.');
    }

    public function update(StoreExperienceRequest $request, Experience $experience): RedirectResponse
    {
        Gate::authorize('update', $experience);

        $data = $request->validated();
        $data['is_current'] = $request->boolean('is_current');
        if ($data['is_current']) {
            $data['end_date'] = null;
        }

        $experience->update($data);

        return redirect()->route('admin.experiences.index')->with('status', 'Experience entry updated.');
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        Gate::authorize('delete', $experience);
        $experience->delete();

        return redirect()->route('admin.experiences.index')->with('status', 'Experience entry deleted.');
    }
}
