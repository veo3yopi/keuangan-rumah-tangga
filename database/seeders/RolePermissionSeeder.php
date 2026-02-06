<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $allPermissions = Permission::query()->get();

        $superAdmin = Role::findOrCreate('super_admin');
        $householdAdmin = Role::findOrCreate('household_admin');
        $householdMember = Role::findOrCreate('household_member');

        $superAdmin->syncPermissions($allPermissions);

        $appResources = [
            'Account',
            'Category',
            'Transaction',
            'Budget',
            'SavingGoal',
        ];

        $appWidgets = [
            'BalanceOverview',
            'CashflowChart',
        ];

        $householdAdminPermissions = $this->permissionsForResources($appResources)
            ->merge($this->permissionsForWidgets($appWidgets));

        $householdAdmin->syncPermissions($householdAdminPermissions);

        $memberPermissions = collect();

        $memberPermissions = $memberPermissions->merge($this->permissionsForResources([
            'Account',
            'Category',
            'Budget',
            'SavingGoal',
        ], ['ViewAny', 'View']));

        $memberPermissions = $memberPermissions->merge($this->permissionsForResources([
            'Transaction',
        ], ['ViewAny', 'View', 'Create', 'Update']));

        $memberPermissions = $memberPermissions->merge($this->permissionsForWidgets($appWidgets));

        $householdMember->syncPermissions($memberPermissions->unique('id'));
    }

    private function permissionsForResources(array $resources, array $allowedActions = []): \Illuminate\Support\Collection
    {
        return Permission::query()
            ->where(function ($query) use ($resources) {
                foreach ($resources as $resource) {
                    $query->orWhere('name', 'like', "%:$resource");
                }
            })
            ->when(! empty($allowedActions), function ($query) use ($allowedActions) {
                $query->where(function ($actionQuery) use ($allowedActions) {
                    foreach ($allowedActions as $action) {
                        $actionQuery->orWhere('name', 'like', "$action:%");
                    }
                });
            })
            ->get();
    }

    private function permissionsForWidgets(array $widgets): \Illuminate\Support\Collection
    {
        return Permission::query()
            ->where(function ($query) use ($widgets) {
                foreach ($widgets as $widget) {
                    $query->orWhere('name', 'like', "%:$widget");
                }
            })
            ->get();
    }
}
