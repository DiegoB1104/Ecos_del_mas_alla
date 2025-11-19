<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Chapter extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'department',
        'location_name',
        'latitude',
        'longitude',
        'video_url',
        'audio_url',
        'cover_image_path',
        'summary',
        'published_at',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'published_at' => 'date',
    ];

    protected $appends = [
        'cover_image_url',
    ];

    protected static function booted(): void
    {
        static::creating(function (Chapter $chapter) {
            if (empty($chapter->slug)) {
                $chapter->slug = Str::slug($chapter->title . '-' . now()->timestamp);
            }
        });
    }

    public function getCoverImageUrlAttribute(): string
    {
        if ($this->cover_image_path && Storage::disk('public')->exists($this->cover_image_path)) {
            return Storage::url($this->cover_image_path);
        }

        return asset('images/LOGO SUCRE.png');
    }
}

