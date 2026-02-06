<?php

namespace App\Models;

use App\Models\Concerns\BelongsToHousehold;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasUuids, BelongsToHousehold;

    protected $fillable = [
        'household_id',
        'category_id',
        'amount_limit',
        'month_year',
    ];

    protected function casts(): array
    {
        return [
            'amount_limit' => 'decimal:2',
            'month_year' => 'date',
        ];
    }

    public function household()
    {
        return $this->belongsTo(Household::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
