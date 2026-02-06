<?php

namespace App\Filament\App\Resources\Budgets\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BudgetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Kategori')
                    ->relationship(
                        'category',
                        'name',
                        modifyQueryUsing: fn ($query) => $query->where('type', 'expense')
                    )
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('amount_limit')
                    ->label('Limit Bulanan')
                    ->numeric()
                    ->required(),
                DatePicker::make('month_year')
                    ->label('Bulan')
                    ->default(now()->startOfMonth())
                    ->required(),
            ]);
    }
}
