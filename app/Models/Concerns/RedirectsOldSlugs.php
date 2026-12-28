<?php

namespace App\Models\Concerns;

use App\Models\SlugRedirect;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Keeps a model's old slugs, so links to its old address still work.
 */
trait RedirectsOldSlugs
{
    /**
     * Save the old slug when it changes, and delete the old slugs with the model.
     */
    protected static function bootRedirectsOldSlugs(): void
    {
        static::updated(function (Model $model): void {
            if ($model->wasChanged('slug')) {
                SlugRedirect::query()->updateOrCreate(
                    ['redirectable_type' => $model->getMorphClass(), 'slug' => $model->getOriginal('slug')],
                    ['redirectable_id' => $model->getKey()],
                );
            }
        });

        static::deleted(fn (Model $model) => $model->slugRedirects()->delete());
    }

    /**
     * The model that an old slug now belongs to, if any.
     */
    public static function findByOldSlug(string $slug): ?static
    {
        return SlugRedirect::query()
            ->where('redirectable_type', (new static)->getMorphClass())
            ->where('slug', $slug)
            ->first()
            ?->redirectable;
    }

    /**
     * The model's old slugs.
     *
     * @return MorphMany<SlugRedirect, $this>
     */
    public function slugRedirects(): MorphMany
    {
        return $this->morphMany(SlugRedirect::class, 'redirectable');
    }
}
