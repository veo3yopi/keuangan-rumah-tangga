<?php

namespace App\Filament\App\Resources\SavingGoals\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SavingGoalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Target')
                    ->required()
                    ->maxLength(255),
                TextInput::make('target_amount')
                    ->label('Target')
                    ->numeric()
                    ->required(),
                TextInput::make('current_amount')
                    ->label('Terkumpul')
                    ->numeric()
                    ->default(0),
                DatePicker::make('target_date')
                    ->label('Target Tanggal'),
            ]);
    }
}
