<?php

namespace App\Domain\Services;

use Illuminate\Support\Facades\Storage;

class SupabaseStorageService extends Service
{
    protected $disk;
    protected $diskName;
    protected $envPrefix;

    public function __construct()
    {
        // If AWS credentials exist, use s3. Otherwise, fallback to public.
        
        $appEnv = env('APP_ENV', 'local');
        if ($appEnv === 'production' || $appEnv === 'staging') {
            $this->diskName = 's3';
        } else {
            $this->diskName = 'public'; // or 'local'
        }

        $this->disk = Storage::disk($this->diskName);

        // Decide prefix based on APP_ENV
        if ($appEnv === 'staging') {
            $this->envPrefix = 'file-storage/staging';
        } elseif ($appEnv === 'production') {
            $this->envPrefix = 'file-storage/production';
        } else {
            $this->envPrefix = ''; // local or dev, no prefix
        }
    }

    /**
     * Upload a file to storage.
     *
     * @param  \Illuminate\Http\UploadedFile $file
     * @param  string $path (example: 'profile/00037.jpg')
     * @return string  The public URL
     */
    public function upload($file, $path)
    {
        // prepend environment prefix if set
        if ($this->envPrefix !== '') {
            $path = $this->envPrefix . '/' . ltrim($path, '/');
        }

        $this->disk->put($path, file_get_contents($file));
        return $this->getPublicUrl($path);
    }

    /**
     * Get a public URL for the file.
     *
     * @param  string $path
     * @return string
     */
    public function getPublicUrl($path)
    {
        if ($this->diskName === 's3') {
            $projectUrl = 'https://pxkxgrajqvbrwqvmoiua.supabase.co';
            $bucket = config('filesystems.disks.s3.bucket');

            return "{$projectUrl}/storage/v1/object/public/{$bucket}/{$path}";
        }

        // Local / Public disk
        return Storage::url($path);
    }
}