<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gallery extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'person_id',
        'title',
        'description',
        'photos',
        'cover_photo',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'photos' => 'array',
        ];
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    public function getImagesListAttribute(): array
    {
        $images = [];

        if (is_array($this->photos)) {
            foreach ($this->photos as $photo) {
                if (!empty($photo)) {
                    $images[] = str_starts_with($photo, 'http') || str_starts_with($photo, '/')
                        ? $photo
                        : \Illuminate\Support\Facades\Storage::url($photo);
                }
            }
        }

        if ($this->relationLoaded('media') && $this->media) {
            foreach ($this->media as $item) {
                if (!empty($item->file_path)) {
                    $url = str_starts_with($item->file_path, 'http') || str_starts_with($item->file_path, '/')
                        ? $item->file_path
                        : \Illuminate\Support\Facades\Storage::url($item->file_path);
                    if (!in_array($url, $images)) {
                        $images[] = $url;
                    }
                }
            }
        }

        if (empty($images) && !empty($this->cover_photo)) {
            $images[] = str_starts_with($this->cover_photo, 'http') || str_starts_with($this->cover_photo, '/')
                ? $this->cover_photo
                : \Illuminate\Support\Facades\Storage::url($this->cover_photo);
        }

        return array_values($images);
    }

    public function getCoverPhotoUrlAttribute(): ?string
    {
        if (empty($this->cover_photo)) {
            $images = $this->images_list;
            return $images[0] ?? null;
        }

        return str_starts_with($this->cover_photo, 'http') || str_starts_with($this->cover_photo, '/')
            ? $this->cover_photo
            : \Illuminate\Support\Facades\Storage::url($this->cover_photo);
    }
}
