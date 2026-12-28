<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\WebinarFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['title', 'slug', 'speaker', 'description', 'starts_at', 'registration_deadline', 'quota', 'poster'])]
class Webinar extends Model
{
    /** @use HasFactory<WebinarFactory> */
    use HasFactory, HasUniqueSlug;

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'registration_deadline' => 'datetime',
            'quota' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function posterUrl(): ?string
    {
        if (! $this->poster) {
            return null;
        }

        return Storage::disk(config('portal.upload_disk', 'public'))->url($this->poster);
    }
}
