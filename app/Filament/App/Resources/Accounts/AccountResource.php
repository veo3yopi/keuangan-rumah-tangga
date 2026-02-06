<?php

namespace App\Filament\App\Resources\Accounts;

use App\Filament\App\Resources\Accounts\Pages\CreateAccount;
use App\Filament\App\Resources\Accounts\Pages\EditAccount;
use App\Filament\App\Resources\Accounts\Pages\ListAccounts;
use App\Filament\App\Resources\Accounts\Schemas\AccountForm;
use App\Filament\App\Resources\Accounts\Tables\AccountsTable;
use App\Models\Account;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AccountResource extends Resource
{
    protected static ?string $model = Account::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    public static function form(Schema $schema): Schema
    {
        return AccountForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AccountsTable::configure($table);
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
            'index' => ListAccounts::route('/'),
            'create' => CreateAccount::route('/create'),
            'edit' => EditAccount::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        $user = auth()->user();

        if (! $user || ! $user->household) {
            return false;
        }

        if ($user->household->isProActive()) {
            return true;
        }

        return Account::query()->count() < 2;
    }
}
