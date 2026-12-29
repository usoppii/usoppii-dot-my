<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['site_name', 'is_published', 'name', 'title', 'location', 'summary', 'links', 'experience', 'skills', 'education', 'footer_credit', 'footer_disclaimer'])]
class Cv extends Model
{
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
