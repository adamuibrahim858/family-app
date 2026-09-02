<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Husband extends Model
{
    use HasFactory;

    protected $fillable = ['person_id', 'status'];

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function marriages(): HasMany
    {
        return $this->hasMany(Marriage::class);
    }
}
