<?php

namespace App\Policies\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

trait ChecksHousehold
{
    protected function isSameHousehold(User $user, Model $record): bool
    {
        return $user->household_id === $record->household_id;
    }
}
