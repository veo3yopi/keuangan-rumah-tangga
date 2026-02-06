<?php

namespace App\Filament\App\Resources\Accounts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(100),
                Select::make('type')
                    ->options([
                        'bank' => 'Bank',
                        'cash' => 'Cash',
                        'e-wallet' => 'E-Wallet',
                    ])
                    ->placeholder('Pilih tipe'),
                TextInput::make('current_balance')
                    ->label('Saldo Awal')
                    ->numeric()
                    ->default(0)
                    ->required(),
            ]);
    }
}
