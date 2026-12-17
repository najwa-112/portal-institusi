<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ImageStorage
{
    /**
     * Disk used for content images (configured via FILESYSTEM_DISK).
     */
    public static function disk(): string
    {
        return (string) config('filesystems.default', 'public');
    }

    /**
     * Store a new uploaded image on the configured disk.
     */
    public static function store(UploadedFile $file, string $directory): string
    {
        $path = $file->store($directory, ['disk' => self::disk(), 'visibility' => 'public']);

        if ($path === false) {
            throw new \RuntimeException('Gagal menyimpan file gambar.');
        }

        return $path;
    }

    /**
     * Run a database transaction after a new image has been stored.
     * Deletes the old image only after the transaction succeeds.
     * If the transaction fails, deletes the newly stored image.
     *
     * @template T
     * @param  callable():T  $callback
     * @param  array<int, array{table:string,column:string}>  $oldPathReferences
     * @return T
     */
    public static function withUploadedImage(?string $newPath, ?string $oldPath, callable $callback, array $oldPathReferences = []): mixed
    {
        try {
            $result = DB::transaction($callback);
        } catch (\Throwable $e) {
            if ($newPath !== null) {
                Storage::disk(self::disk())->delete($newPath);
            }

            throw $e;
        }

        if ($newPath !== null && $oldPath !== null && $newPath !== $oldPath) {
            self::deleteIfUnused($oldPath, $oldPathReferences);
        }

        return $result;
    }

    /**
     * Delete an image only when no other records reference it.
     *
     * @param  array<int, array{table:string,column:string}>  $references
     */
    public static function deleteIfUnused(string $path, array $references = []): void
    {
        if ($path === '') {
            return;
        }

        foreach ($references as $reference) {
            $exists = DB::table($reference['table'])
                ->where($reference['column'], $path)
                ->exists();

            if ($exists) {
                return;
            }
        }

        Storage::disk(self::disk())->delete($path);
    }

    /**
     * References for image paths across content tables.
     *
     * @return array<int, array{table:string,column:string}>
     */
    public static function contentImageReferences(): array
    {
        return [
            ['table' => 'posts', 'column' => 'image_path'],
            ['table' => 'pages', 'column' => 'image_path'],
            ['table' => 'study_programs', 'column' => 'image_path'],
            ['table' => 'facilities', 'column' => 'image_path'],
            ['table' => 'hero_slides', 'column' => 'image_path'],
            ['table' => 'testimonials', 'column' => 'image_path'],
            ['table' => 'student_achievements', 'column' => 'image_path'],
        ];
    }
}
