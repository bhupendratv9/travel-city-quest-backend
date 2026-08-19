<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Intervention\Image\Laravel\Facades\Image;

class UploadService
{
    private const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2 MB
    private const MAX_WIDTH = 1024;
    private const MAX_HEIGHT = 1024;
    /**
     * CMS / General WebP Upload
     */
    // public function uploadWebp(
    //     UploadedFile $file,
    //     string $path,
    //     string $name = 'image'
    // ): string {

    //     $destination = public_path($path);

    //     if (!file_exists($destination)) {
    //         mkdir($destination, 0755, true);
    //     }

    //     $filename =
    //         Str::slug($name)
    //         . '-'
    //         . time()
    //         . '-'
    //         . uniqid()
    //         . '.webp';

    //     $image = Image::read($file);

    //     $image
    //         ->toWebp(85)
    //         ->save($destination . '/' . $filename);

    //     return $path . '/' . $filename;
    // }

    public function uploadWebp(
        UploadedFile $file,
        string $path,
        string $name = 'image'
    ): string {

        // Validate file size
        if ($file->getSize() > self::MAX_FILE_SIZE) {
            throw new \Exception('Image size must not exceed 2 MB.');
        }

        $image = Image::read($file);

        // Validate dimensions
        if (
            $image->width() > self::MAX_WIDTH ||
            $image->height() > self::MAX_HEIGHT
        ) {
            throw new \Exception(
                'Image dimensions must not exceed 1024x1024 pixels.'
            );
        }

        $destination = public_path($path);

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $filename =
            Str::slug($name)
            . '-'
            . time()
            . '-'
            . uniqid()
            . '.webp';

        $image
            ->toWebp(85)
            ->save($destination . '/' . $filename);

        return $path . '/' . $filename;
    }

    public function uploadWebpFromPath(
        string $filePath,
        string $path,
        string $name = 'image'
    ): string {

        if (!file_exists($filePath)) {
            throw new \Exception("File does not exist: {$filePath}");
        }

        if (filesize($filePath) > self::MAX_FILE_SIZE) {
            throw new \Exception(
                'Image size must not exceed 2 MB.'
            );
        }

        $image = Image::read($filePath);

        // if (
        //     $image->width() > self::MAX_WIDTH ||
        //     $image->height() > self::MAX_HEIGHT
        // ) {
        //     throw new \Exception(
        //         'Image dimensions must not exceed 1024x1024 pixels.'
        //     );
        // }

        $destination = public_path($path);

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $filename =
            Str::slug($name)
            . '-'
            . time()
            . '-'
            . uniqid()
            . '.webp';

        $image
            ->toWebp(100)
            ->save($destination . '/' . $filename);

        return $path . '/' . $filename;
    }

    public function uploadUserImage(UploadedFile $file): string
    {
        return $this->uploadWebp($file, 'uploads/users', 'user');
    }


    public function uploadFromUrl(string $url, string $path = 'uploads/users'): ?string
    {
        try {
            $content = Http::get($url)->body();

            $destination = public_path($path);

            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            $filename =
                'user-' .
                Str::uuid() .
                '.webp';

            $image = Image::read($content);

            $image
                ->toWebp(85)
                ->save($destination . '/' . $filename);

            return $path . '/' . $filename;
        } catch (\Throwable $e) {
            report($e);
            return null;
        }
    }
}
