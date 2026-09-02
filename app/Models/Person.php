<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Person extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'persons';

    protected $fillable = [
        'title',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'date_of_birth',
        'date_of_death',
        'place_of_birth',
        'nationality',
        'state',
        'lga',
        'village',
        'home_address',
        'current_address',
        'occupation',
        'company',
        'phone',
        'email',
        'religion',
        'tribe',
        'marital_status',
        'blood_group',
        'genotype',
        'biography',
        'passport',
        'father_id',
        'mother_id',
        'created_by',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'date_of_death' => 'date',
        ];
    }

    public function getFullNameAttribute(): string
    {
        $parts = array_filter([$this->title, $this->first_name, $this->middle_name, $this->last_name]);
        return implode(' ', $parts);
    }

    public function getAgeAttribute(): ?int
    {
        if (!$this->date_of_birth) {
            return null;
        }

        $endDate = $this->date_of_death ?? now();
        return (int) $this->date_of_birth->diffInYears($endDate);
    }

    public function father(): BelongsTo
    {
        return $this->belongsTo(self::class, 'father_id');
    }

    public function mother(): BelongsTo
    {
        return $this->belongsTo(self::class, 'mother_id');
    }

    public function fatheredChildren(): HasMany
    {
        return $this->hasMany(self::class, 'father_id');
    }

    public function motheredChildren(): HasMany
    {
        return $this->hasMany(self::class, 'mother_id');
    }

    public function husband(): HasOne
    {
        return $this->hasOne(Husband::class);
    }

    public function wife(): HasOne
    {
        return $this->hasOne(Wife::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    public function documentaries(): HasMany
    {
        return $this->hasMany(Documentary::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    public function childRecords(): HasMany
    {
        return $this->hasMany(Child::class, 'person_id');
    }
}
