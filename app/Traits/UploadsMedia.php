<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait UploadsMedia
{
    /**
     * Upload a single file.
     *
     * @param  string|null  $folder
     * @param  string  $disk
     * @param  string|null  $filename
     * @return string|false
     */
    public function uploadOne(UploadedFile $file, $folder = null, $disk = 'public', $filename = null)
    {
        $name = ! is_null($filename) ? $filename : Str::random(25);

        return $file->storeAs(
            $folder,
            $name.'.'.$file->getClientOriginalExtension(),
            $disk
        );
    }

    /**
     * Delete a single file.
     *
     * @param  string  $path
     * @param  string  $disk
     * @return bool
     */
    public function deleteOne($path, $disk = 'public')
    {
        if (Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->delete($path);
        }

        return false;
    }

    /**
     * Upload multiple files.
     *
     * @param  array<UploadedFile>  $files
     * @return array<string>
     */
    public function uploadMany(array $files, ?string $folder = null, string $disk = 'public'): array
    {
        return collect($files)
            ->map(fn ($file) => $this->uploadOne($file, $folder, $disk))
            ->filter()
            ->values()
            ->toArray();
    }

    /**
     * Delete multiple files.
     *
     * @param  array<string>  $paths
     */
    public function deleteMany(array $paths, string $disk = 'public'): void
    {
        foreach ($paths as $path) {
            $this->deleteOne($path, $disk);
        }
    }
}
