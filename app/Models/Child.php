<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Child extends Model
{
    use HasFactory;

    protected $fillable = [
        'marriage_id',
        'person_id',
        'wedlock',
        'birth_order',
        'adopted',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'wedlock' => 'boolean',
            'adopted' => 'boolean',
        ];
    }

    public function marriage(): BelongsTo
    {
        return $this->belongsTo(Marriage::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }
}
