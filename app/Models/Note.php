<?php

namespace App\Models;

use App\Models\Concerns\RedirectsOldSlugs;
use Database\Factories\NoteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['title', 'slug', 'summary', 'category', 'body', 'is_published', 'published_at'])]
class Note extends Model
{
    /** @use HasFactory<NoteFactory> */
    use HasFactory, RedirectsOldSlugs;

    /**
     * Date a note the first time it is published.
     */
    protected static function booted(): void
    {
        static::saving(function (Note $note): void {
            if ($note->is_published && $note->published_at === null) {
                $note->published_at = today();
            }
        });
    }

    /**
     * Only notes visitors may see, newest first.
     *
     * @param  Builder<Note>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)->latest('published_at')->latest('id');
    }

    /**
     * Minutes to read the text, at 200 words a minute, never less than 1.
     *
     * @return Attribute<int, never>
     */
    protected function readingMinutes(): Attribute
    {
        return Attribute::get(fn (): int => max(1, (int) ceil(Str::wordCount($this->body ?? '') / 200)));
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
            'published_at' => 'date',
        ];
    }
}
