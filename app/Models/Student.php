<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'name',
        'nim',
    ];

    public function dues(): HasMany
    {
        return $this->hasMany(StudentDue::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function isPaidForPeriod(string $periodKey): bool
    {
        if ($this->relationLoaded('dues')) {
            return $this->dues->contains('period_key', $periodKey);
        }

        return $this->dues()->where('period_key', $periodKey)->exists();
    }
}
