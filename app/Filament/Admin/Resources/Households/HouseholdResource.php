<?php

namespace App\Filament\Admin\Resources\Households;

use App\Filament\Admin\Resources\Households\Pages\CreateHousehold;
use App\Filament\Admin\Resources\Households\Pages\EditHousehold;
use App\Filament\Admin\Resources\Households\Pages\ListHouseholds;
use App\Filament\Admin\Resources\Households\Schemas\HouseholdForm;
use App\Filament\Admin\Resources\Households\Tables\HouseholdsTable;
use App\Models\Household;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HouseholdResource extends Resource
{
    protected static ?string $model = Household::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    public static function form(Schema $schema): Schema
    {
        return HouseholdForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HouseholdsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHouseholds::route('/'),
            'create' => CreateHousehold::route('/create'),
            'edit' => EditHousehold::route('/{record}/edit'),
        ];
    }
}
