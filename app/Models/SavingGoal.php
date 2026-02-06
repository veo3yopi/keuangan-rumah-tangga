<?php

namespace App\Models;

use App\Models\Concerns\BelongsToHousehold;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SavingGoal extends Model
{
    use HasUuids, BelongsToHousehold;

    protected $fillable = [
        'household_id',
        'name',
        'target_amount',
        'current_amount',
        'target_date',
    ];

    protected function casts(): array
    {
        return [
            'target_amount' => 'decimal:2',
            'current_amount' => 'decimal:2',
            'target_date' => 'date',
        ];
    }

    public function household()
    {
        return $this->belongsTo(Household::class);
    }
}
