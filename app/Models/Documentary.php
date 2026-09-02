<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Documentary extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'person_id',
        'title',
        'content',
        'photos',
        'video_url',
        'document',
        'published_date',
        'created_by',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'photos' => 'array',
            'published_date' => 'date',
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
}
