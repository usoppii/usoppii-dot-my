<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'summary', 'year', 'tech', 'live_url', 'repo_url', 'body', 'is_published', 'sort_order'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    /**
     * Place new projects at the end of the list.
     */
    protected static function booted(): void
    {
        static::creating(function (Project $project): void {
            $project->sort_order ??= (int) static::max('sort_order') + 1;
        });
    }

    /**
     * Only projects visitors may see, in the owner's order.
     *
     * @param  Builder<Project>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort_order');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tech' => 'array',
            'is_published' => 'boolean',
            'year' => 'integer',
            'sort_order' => 'integer',
        ];
    }
}
