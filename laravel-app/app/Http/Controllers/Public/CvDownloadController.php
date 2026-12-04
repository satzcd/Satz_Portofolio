<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CvDownloadController extends Controller
{
    public function download(): StreamedResponse
    {
        $profile = Profile::query()->first();

        if (! $profile || ! $profile->cv_path || ! Storage::disk('public')->exists($profile->cv_path)) {
            abort(404, 'No published CV file is currently available.');
        }

        $downloadName = $profile->cv_original_name ?: 'Satria_Armanda_Lubis_CV.pdf';

        return Storage::disk('public')->download($profile->cv_path, $downloadName, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
