<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSkillRequest;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Skill::class);

        $skills = Skill::query()->ordered()->get();
        $categories = Skill::STACK_CATEGORIES + [Skill::CAPABILITY_CATEGORY => 'CORE CAPABILITIES'];

        return view('admin.skills.index', compact('skills', 'categories'));
    }

    public function store(StoreSkillRequest $request): RedirectResponse
    {
        Gate::authorize('create', Skill::class);

        $data = $request->validated();
        $prefix = $data['category'] === Skill::CAPABILITY_CATEGORY ? 'capability-' : '';
        $data['slug'] = ! empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($prefix.$data['name']);

        Skill::create($data);

        return redirect()->route('admin.skills.index')->with('status', 'Skill added.');
    }

    public function update(StoreSkillRequest $request, Skill $skill): RedirectResponse
    {
        Gate::authorize('update', $skill);

        $data = $request->validated();
        $prefix = $data['category'] === Skill::CAPABILITY_CATEGORY ? 'capability-' : '';
        $data['slug'] = ! empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($prefix.$data['name']);

        $skill->update($data);

        return redirect()->route('admin.skills.index')->with('status', 'Skill updated.');
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        Gate::authorize('delete', $skill);
        $skill->delete();

        return redirect()->route('admin.skills.index')->with('status', 'Skill removed.');
    }
}
