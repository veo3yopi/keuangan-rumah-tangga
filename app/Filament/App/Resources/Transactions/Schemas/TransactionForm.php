<?php

namespace App\Filament\App\Resources\Transactions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\SpatieLaravelMediaLibraryPlugin\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Schemas\Schema;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('account_id')
                    ->label('Dompet')
                    ->relationship('account', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('type')
                    ->label('Tipe')
                    ->options([
                        'income' => 'Pemasukan',
                        'expense' => 'Pengeluaran',
                        'transfer' => 'Transfer',
                    ])
                    ->required(),
                Select::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('amount')
                    ->label('Jumlah')
                    ->numeric()
                    ->required(),
                DatePicker::make('transaction_date')
                    ->label('Tanggal')
                    ->default(now())
                    ->required(),
                Textarea::make('description')
                    ->label('Catatan')
                    ->rows(3),
                SpatieMediaLibraryFileUpload::make('receipt')
                    ->label('Foto Struk')
                    ->collection('receipt')
                    ->image()
                    ->maxSize(2048),
            ]);
    }
}
