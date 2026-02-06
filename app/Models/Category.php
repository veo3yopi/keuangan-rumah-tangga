<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasUuids;

    protected $fillable = [
        'household_id',
        'name',
        'type',
        'icon',
        'color',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $category): void {
            if (empty($category->household_id) && auth()->check()) {
                $category->household_id = auth()->user()->household_id;
            }
        });

        static::addGlobalScope('household_or_global', function ($builder): void {
            if (auth()->check() && auth()->user()->household_id) {
                $builder->where(function ($query): void {
                    $query->where('household_id', auth()->user()->household_id)
                        ->orWhereNull('household_id');
                });
            }
        });
    }

    public function household()
    {
        return $this->belongsTo(Household::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
