<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageService
{
    protected ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    public function uploadEventCover(UploadedFile $file): string
    {
        return $this->storeResizedImage($file, 'events', 1200, 675);
    }

    public function uploadAvatar(UploadedFile $file): string
    {
        return $this->storeResizedImage($file, 'avatars', 300, 300, true);
    }

    public function delete(?string $path): bool
    {
        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }

    protected function storeResizedImage(
        UploadedFile $file,
        string $directory,
        int $width,
        int $height,
        bool $useCover = false,
    ): string {
        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = Str::uuid() . '.' . $extension;
        $path = $directory . '/' . $filename;

        Storage::disk('public')->makeDirectory($directory);

        $image = $this->manager->decodePath($file->getRealPath());

        if ($useCover) {
            $image->cover($width, $height);
        } else {
            $image->scale(width: $width);
        }

        Storage::disk('public')->put($path, (string) $image->encode());

        return $path;
    }
}
