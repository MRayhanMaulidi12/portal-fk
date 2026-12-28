<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageStorage
{
    public function store(UploadedFile $file, string $folder): string
    {
        return $file->store($folder, $this->disk());
    }

    public function replace(?string $oldPath, UploadedFile $file, string $folder): string
    {
        $newPath = $this->store($file, $folder);
        $this->delete($oldPath);

        return $newPath;
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        $disk = Storage::disk($this->disk());

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    private function disk(): string
    {
        return config('portal.upload_disk', 'public');
    }
}
