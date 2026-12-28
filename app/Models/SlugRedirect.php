<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * An old web address of a project or note, kept so old links still work.
 */
#[Fillable(['redirectable_type', 'redirectable_id', 'slug'])]
class SlugRedirect extends Model
{
    /**
     * The project or note the old address now belongs to.
     *
     * @return MorphTo<Model, $this>
     */
    public function redirectable(): MorphTo
    {
        return $this->morphTo();
    }
}
