<?php

namespace App\Filament\App\Resources\SavingGoals\Pages;

use App\Filament\App\Resources\SavingGoals\SavingGoalResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSavingGoals extends ListRecords
{
    protected static string $resource = SavingGoalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
