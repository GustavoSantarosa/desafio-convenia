<?php

declare(strict_types = 1);

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait OwnerTrait
{
    protected static function bootOwnerTrait(): void
    {
        static::creating(function (Model $model): void {
            if (auth()->check() && !$model->owner_id) {
                $model->owner_id = auth()->id();
            }
        });

        static::addGlobalScope('byOwner', function (Builder $builder): void {
            $builder->whereOwnerId(auth()->id());
        });
    }
}
