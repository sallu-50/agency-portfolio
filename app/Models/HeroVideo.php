<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HeroVideo extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::updating(function (HeroVideo $video) {
            if ($video->isDirty('video_path')) {
                static::deleteStoredFile($video->getOriginal('video_path'));
            }

            if ($video->isDirty('poster_image')) {
                static::deleteStoredFile($video->getOriginal('poster_image'));
            }
        });

        static::deleting(function (HeroVideo $video) {
            static::deleteStoredFile($video->video_path);
            static::deleteStoredFile($video->poster_image);
        });
    }

    protected static function deleteStoredFile(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'image/')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function getVideoUrlAttribute(): ?string
    {
        if (! filled($this->video_path)) {
            return null;
        }

        if (str_starts_with($this->video_path, 'http://') || str_starts_with($this->video_path, 'https://')) {
            return $this->video_path;
        }

        return asset('storage/'.ltrim($this->video_path, '/'));
    }

    public function getPosterUrlAttribute(): ?string
    {
        if (! filled($this->poster_image)) {
            return null;
        }

        if (str_starts_with($this->poster_image, 'http://') || str_starts_with($this->poster_image, 'https://')) {
            return $this->poster_image;
        }

        if (str_starts_with($this->poster_image, 'image/')) {
            return asset($this->poster_image);
        }

        return asset('storage/'.ltrim($this->poster_image, '/'));
    }
}
