<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProjectRequest;
use App\Http\Requests\Admin\UpdateProjectRequest;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Skill;
use App\Services\FileStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Project::class);

        $projects = Project::query()
            ->with(['skills', 'images'])
            ->ordered()
            ->paginate(12);

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        Gate::authorize('create', Project::class);

        $skills = Skill::query()->technologies()->ordered()->get();

        return view('admin.projects.create', compact('skills'));
    }

    public function store(StoreProjectRequest $request, FileStorageService $fileStorage): RedirectResponse
    {
        Gate::authorize('create', Project::class);

        DB::transaction(function () use ($request, $fileStorage): void {
            $data = $request->safe()->except(['skills', 'thumbnail', 'gallery', 'highlights_text']);
            $data['slug'] = ! empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['title']);
            $data['is_featured'] = $request->boolean('is_featured');
            $data['highlights'] = $this->parseHighlights($request->input('highlights_text'));

            if ($request->hasFile('thumbnail')) {
                $data['thumbnail_path'] = $fileStorage->storePublicFile($request->file('thumbnail'), 'projects/thumbnails');
            }

            $project = Project::create($data);
            $project->skills()->sync($request->input('skills', []));

            if ($request->hasFile('gallery')) {
                foreach ($request->file('gallery') as $index => $imageFile) {
                    $project->images()->create([
                        'image_path' => $fileStorage->storePublicFile($imageFile, 'projects/gallery'),
                        'sort_order' => $index + 1,
                    ]);
                }
            }
        });

        return redirect()->route('admin.projects.index')
            ->with('status', 'Project created successfully.');
    }

    public function edit(Project $project): View
    {
        Gate::authorize('update', $project);

        $project->load(['skills', 'images']);
        $skills = Skill::query()->technologies()->ordered()->get();

        return view('admin.projects.edit', compact('project', 'skills'));
    }

    public function update(UpdateProjectRequest $request, Project $project, FileStorageService $fileStorage): RedirectResponse
    {
        Gate::authorize('update', $project);

        DB::transaction(function () use ($request, $project, $fileStorage): void {
            $data = $request->safe()->except(['skills', 'thumbnail', 'gallery', 'highlights_text']);
            $data['slug'] = ! empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['title']);
            $data['is_featured'] = $request->boolean('is_featured');
            $data['highlights'] = $this->parseHighlights($request->input('highlights_text'));

            if ($request->hasFile('thumbnail')) {
                $data['thumbnail_path'] = $fileStorage->storePublicFile(
                    $request->file('thumbnail'),
                    'projects/thumbnails',
                    $project->thumbnail_path
                );
            }

            $project->update($data);
            $project->skills()->sync($request->input('skills', []));

            if ($request->hasFile('gallery')) {
                $nextOrder = (int) $project->images()->max('sort_order');
                foreach ($request->file('gallery') as $imageFile) {
                    $nextOrder++;
                    $project->images()->create([
                        'image_path' => $fileStorage->storePublicFile($imageFile, 'projects/gallery'),
                        'sort_order' => $nextOrder,
                    ]);
                }
            }
        });

        return redirect()->route('admin.projects.edit', $project)
            ->with('status', 'Project updated successfully.');
    }

    public function destroy(Project $project, FileStorageService $fileStorage): RedirectResponse
    {
        Gate::authorize('delete', $project);

        $fileStorage->deletePublicFile($project->thumbnail_path);
        foreach ($project->images as $image) {
            $fileStorage->deletePublicFile($image->image_path);
        }

        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('status', 'Project deleted.');
    }

    public function destroyImage(Project $project, ProjectImage $image, FileStorageService $fileStorage): RedirectResponse
    {
        Gate::authorize('update', $project);

        if ($image->project_id !== $project->id) {
            abort(404);
        }

        $fileStorage->deletePublicFile($image->image_path);
        $image->delete();

        return back()->with('status', 'Gallery image removed.');
    }

    private function parseHighlights(?string $raw): array
    {
        if (! $raw) {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n/', $raw) ?: [])
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}
