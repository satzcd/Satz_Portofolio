<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRecommendationRequest;
use App\Models\Recommendation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RecommendationController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Recommendation::class);

        $recommendations = Recommendation::query()->orderBy('sort_order')->latest()->get();

        return view('admin.recommendations.index', compact('recommendations'));
    }

    public function store(StoreRecommendationRequest $request): RedirectResponse
    {
        Gate::authorize('create', Recommendation::class);

        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');
        Recommendation::create($data);

        return redirect()->route('admin.recommendations.index')->with('status', 'Recommendation added.');
    }

    public function update(StoreRecommendationRequest $request, Recommendation $recommendation): RedirectResponse
    {
        Gate::authorize('update', $recommendation);

        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');
        $recommendation->update($data);

        return redirect()->route('admin.recommendations.index')->with('status', 'Recommendation updated.');
    }

    public function destroy(Recommendation $recommendation): RedirectResponse
    {
        Gate::authorize('delete', $recommendation);
        $recommendation->delete();

        return redirect()->route('admin.recommendations.index')->with('status', 'Recommendation deleted.');
    }
}
