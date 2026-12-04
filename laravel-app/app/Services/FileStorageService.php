<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileStorageService
{
    public function storePublicFile(UploadedFile $file, string $directory, ?string $previousPath = null): string
    {
        if ($previousPath && ! str_starts_with($previousPath, 'http')) {
            $this->deletePublicFile($previousPath);
        }

        $extension = $file->guessExtension() ?: $file->getClientOriginalExtension();
        $filename = Str::uuid()->toString().'.'.$extension;

        return $file->storeAs($directory, $filename, 'public');
    }

    public function deletePublicFile(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
