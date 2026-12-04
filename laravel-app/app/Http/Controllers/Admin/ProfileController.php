<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateProfileRequest;
use App\Models\Profile;
use App\Services\FileStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $profile = Profile::query()->firstOrFail();
        Gate::authorize('update', $profile);

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(UpdateProfileRequest $request, FileStorageService $fileStorage): RedirectResponse
    {
        $profile = Profile::query()->firstOrFail();
        Gate::authorize('update', $profile);

        $data = $request->safe()->except(['avatar', 'cv_file']);
        $data['is_available_for_roles'] = $request->boolean('is_available_for_roles');

        if ($request->hasFile('avatar')) {
            $data['avatar_path'] = $fileStorage->storePublicFile(
                $request->file('avatar'),
                'profile',
                $profile->avatar_path
            );
        }

        if ($request->hasFile('cv_file')) {
            $cvFile = $request->file('cv_file');
            $data['cv_path'] = $fileStorage->storePublicFile($cvFile, 'cv', $profile->cv_path);
            $data['cv_original_name'] = $cvFile->getClientOriginalName();
            $data['cv_updated_at'] = now();
        }

        $profile->update($data);

        return redirect()->route('admin.profile.edit')
            ->with('status', 'Profile and CV settings updated.');
    }
}
