<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['site_name', 'is_published', 'name', 'title', 'location', 'summary', 'photo', 'photo_casual', 'links', 'experience', 'skills', 'education', 'footer_credit', 'footer_disclaimer'])]
class Cv extends Model
{
    /**
     * Delete a photo file once it is replaced or removed.
     */
    protected static function booted(): void
    {
        static::updated(function (Cv $cv): void {
            foreach (['photo', 'photo_casual'] as $field) {
                if ($cv->wasChanged($field) && filled($cv->getOriginal($field))) {
                    Storage::disk('public')->delete($cv->getOriginal($field));
                }
            }
        });
    }

    /**
     * The one CV, loaded once per request. The migration creates it.
     */
    public static function current(): self
    {
        return once(fn (): self => static::query()->sole());
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'links' => 'array',
            'experience' => 'array',
            'skills' => 'array',
            'education' => 'array',
        ];
    }
}
