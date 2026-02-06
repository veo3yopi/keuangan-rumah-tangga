<?php

namespace App\Filament\App\Resources\Categories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CategoryForm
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
                        'income' => 'Pemasukan',
                        'expense' => 'Pengeluaran',
                    ])
                    ->required(),
                TextInput::make('icon')
                    ->helperText('Nama ikon Heroicon, contoh: heroicon-o-shopping-bag')
                    ->maxLength(50),
                TextInput::make('color')
                    ->label('Warna (HEX)')
                    ->placeholder('#10B981')
                    ->maxLength(20),
            ]);
    }
}
