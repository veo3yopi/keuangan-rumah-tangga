<?php

namespace App\Filament\Admin\Resources\Households\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HouseholdForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Keluarga')
                    ->required()
                    ->maxLength(255),
                DateTimePicker::make('pro_until')
                    ->label('PRO Sampai'),
            ]);
    }
}
