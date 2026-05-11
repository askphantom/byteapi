<?php

namespace App\Services;

use DateTimeInterface;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class S3FileService
{
    protected FilesystemAdapter $disk;

    public function __construct(string $disk = 's3')
    {
        $this->disk = Storage::disk($disk);
    }

    public function upload(string $path, string|UploadedFile $contents, string $visibility = 'private'): string
    {
        if ($contents instanceof UploadedFile) {
            $directory = trim(dirname($path), '/\\');
            $filename = basename($path);
            $storedPath = $this->disk->putFileAs($directory === '.' ? '' : $directory, $contents, $filename, $visibility);

            if ($storedPath === false) {
                throw new RuntimeException('Failed to upload file to S3.');
            }

            return $storedPath;
        }

        $success = $this->disk->put($path, $contents, $visibility);

        if ($success === false) {
            throw new RuntimeException('Failed to upload content to S3.');
        }

        return $path;
    }

    public function uploadFile(UploadedFile $file, string $directory = '', string $visibility = 'private'): string
    {
        $storedPath = $this->disk->putFile($directory, $file, $visibility);

        if ($storedPath === false) {
            throw new RuntimeException('Failed to upload file to S3.');
        }

        return $storedPath;
    }

    public function exists(string $path): bool
    {
        return $this->disk->exists($path);
    }

    public function delete(string $path): bool
    {
        return $this->disk->delete($path);
    }

    public function deleteMultiple(array $paths): bool
    {
        return $this->disk->delete($paths);
    }

    public function read(string $path): string
    {
        return $this->disk->get($path);
    }

    public function getUrl(string $path): string
    {
        return $this->disk->url($path);
    }

    public function temporaryUrl(string $path, DateTimeInterface $expiration, array $options = []): string
    {
        return $this->disk->temporaryUrl($path, $expiration, $options);
    }

    public function listFiles(string $directory = '', bool $recursive = false): array
    {
        return $this->disk->files($directory, $recursive);
    }

    public function listDirectories(string $directory = '', bool $recursive = false): array
    {
        return $this->disk->directories($directory, $recursive);
    }

    public function move(string $from, string $to): bool
    {
        return $this->disk->move($from, $to);
    }

    public function copy(string $from, string $to): bool
    {
        return $this->disk->copy($from, $to);
    }
}
