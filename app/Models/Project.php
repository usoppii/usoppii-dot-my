<?php

namespace App\Models;

use App\Models\Concerns\RedirectsOldSlugs;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['title', 'slug', 'summary', 'year', 'tech', 'live_url', 'repo_url', 'body', 'screenshots', 'is_published', 'is_featured', 'sort_order'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, RedirectsOldSlugs;

    /**
     * Place new projects at the end of the list, record screenshot sizes,
     * and delete screenshot files that are no longer used.
     */
    protected static function booted(): void
    {
        static::creating(function (Project $project): void {
            $project->sort_order ??= (int) static::max('sort_order') + 1;
        });

        static::saving(function (Project $project): void {
            $project->screenshots = array_map(function (array $screenshot): array {
                $disk = Storage::disk('public');

                if ($disk->exists($screenshot['path'])) {
                    [$screenshot['width'], $screenshot['height']] = getimagesize($disk->path($screenshot['path']));
                }

                return $screenshot;
            }, $project->screenshots ?? []);
        });

        static::updated(function (Project $project): void {
            Storage::disk('public')->delete(array_diff(
                array_column($project->getOriginal('screenshots') ?? [], 'path'),
                array_column($project->screenshots, 'path'),
            ));
        });

        static::deleted(function (Project $project): void {
            Storage::disk('public')->delete(array_column($project->screenshots ?? [], 'path'));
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
     * The published projects picked for the CV page, at most 3, in the owner's order.
     *
     * @param  Builder<Project>  $query
     */
    #[Scope]
    protected function featured(Builder $query): void
    {
        $query->published()->where('is_featured', true)->limit(3);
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
            'screenshots' => 'array',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'year' => 'integer',
            'sort_order' => 'integer',
        ];
    }
}
