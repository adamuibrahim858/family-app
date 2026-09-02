<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Marriage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'husband_id',
        'wife_id',
        'marriage_type',
        'status',
        'marriage_date',
        'marriage_place',
        'divorce_date',
        'dowry',
        'marriage_certificate',
        'remarks',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'marriage_date' => 'date',
            'divorce_date' => 'date',
            'dowry' => 'decimal:2',
        ];
    }

    public function husband(): BelongsTo
    {
        return $this->belongsTo(Husband::class);
    }

    public function wife(): BelongsTo
    {
        return $this->belongsTo(Wife::class);
    }

    public function children(): HasMany
    {
        return $this->hasMany(Child::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
