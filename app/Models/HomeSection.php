<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class HomeSection extends Model
{
    protected $fillable = [
        'key', 'eyebrow', 'title', 'highlight', 'description', 'tag',
        'image', 'image_2', 'video',
        'button_text', 'button_url', 'button_2_text', 'button_2_url', 'status',
    ];

    protected $casts = ['status' => 'boolean'];

    // active sections keyed by their key: $sec['video'], $sec->has('video')
    public static function keyed()
    {
        return static::where('status', true)->get()->keyBy('key');
    }

    // files seeded from the static theme live under assets/, uploads live on the public disk
    public static function isUploaded(?string $path): bool
    {
        return $path && !Str::startsWith($path, ['assets/', 'http://', 'https://']);
    }

    public static function mediaUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return Str::startsWith($path, 'assets/') ? asset($path) : asset('storage/' . $path);
    }

    public function getImageUrlAttribute(): ?string
    {
        return static::mediaUrl($this->image);
    }

    public function getImage2UrlAttribute(): ?string
    {
        return static::mediaUrl($this->image_2);
    }

    public function getVideoUrlAttribute(): ?string
    {
        return static::mediaUrl($this->video);
    }
}