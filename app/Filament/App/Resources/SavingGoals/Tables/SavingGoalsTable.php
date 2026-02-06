<?php

namespace App\Filament\App\Resources\SavingGoals\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SavingGoalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Target')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('current_amount')
                    ->label('Terkumpul')
                    ->money('IDR', true)
                    ->sortable(),
                TextColumn::make('target_amount')
                    ->label('Target')
                    ->money('IDR', true)
                    ->sortable(),
                TextColumn::make('progress')
                    ->label('Progress')
                    ->state(function ($record): string {
                        if ((float) $record->target_amount <= 0) {
                            return '0%';
                        }

                        $percent = ((float) $record->current_amount / (float) $record->target_amount) * 100;

                        return number_format(min(100, $percent), 1) . '%';
                    })
                    ->badge(),
                TextColumn::make('target_date')
                    ->label('Target Tanggal')
                    ->date('d M Y')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
