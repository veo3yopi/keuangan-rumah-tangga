<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\SavingGoal;
use Illuminate\Auth\Access\HandlesAuthorization;

class SavingGoalPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:SavingGoal');
    }

    public function view(AuthUser $authUser, SavingGoal $savingGoal): bool
    {
        return $authUser->can('View:SavingGoal');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:SavingGoal');
    }

    public function update(AuthUser $authUser, SavingGoal $savingGoal): bool
    {
        return $authUser->can('Update:SavingGoal');
    }

    public function delete(AuthUser $authUser, SavingGoal $savingGoal): bool
    {
        return $authUser->can('Delete:SavingGoal');
    }

    public function restore(AuthUser $authUser, SavingGoal $savingGoal): bool
    {
        return $authUser->can('Restore:SavingGoal');
    }

    public function forceDelete(AuthUser $authUser, SavingGoal $savingGoal): bool
    {
        return $authUser->can('ForceDelete:SavingGoal');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:SavingGoal');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:SavingGoal');
    }

    public function replicate(AuthUser $authUser, SavingGoal $savingGoal): bool
    {
        return $authUser->can('Replicate:SavingGoal');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:SavingGoal');
    }

}