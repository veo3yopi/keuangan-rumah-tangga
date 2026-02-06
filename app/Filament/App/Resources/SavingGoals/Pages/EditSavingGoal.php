<?php

namespace App\Filament\App\Resources\SavingGoals\Pages;

use App\Filament\App\Resources\SavingGoals\SavingGoalResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSavingGoal extends EditRecord
{
    protected static string $resource = SavingGoalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
