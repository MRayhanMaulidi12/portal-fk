<?php

namespace App\Models;

use Database\Factories\WebinarFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'slug', 'speaker', 'description', 'starts_at', 'registration_deadline', 'quota', 'poster'])]
class Webinar extends Model
{
    /** @use HasFactory<WebinarFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'registration_deadline' => 'datetime',
            'quota' => 'integer',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }
}
