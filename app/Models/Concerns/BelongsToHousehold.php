<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait BelongsToHousehold
{
    protected static function bootBelongsToHousehold(): void
    {
        static::creating(function (Model $model): void {
            if (! array_key_exists('household_id', $model->getAttributes()) && auth()->check()) {
                $model->household_id = auth()->user()->household_id;
            }
        });

        static::addGlobalScope('household', function (Builder $builder): void {
            if (auth()->check() && auth()->user()->household_id) {
                $builder->where(
                    $builder->getModel()->getTable() . '.household_id',
                    auth()->user()->household_id
                );
            }
        });
    }

    public function scopeWithoutHouseholdScope(Builder $query): Builder
    {
        return $query->withoutGlobalScope('household');
    }
}
