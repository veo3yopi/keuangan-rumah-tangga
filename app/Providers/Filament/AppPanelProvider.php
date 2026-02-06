<?php

namespace App\Providers\Filament;

use App\Models\Household;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use App\Filament\App\Widgets\BalanceOverview;
use App\Filament\App\Widgets\CashflowChart;
use App\Filament\App\Resources\Accounts\AccountResource;
use App\Filament\App\Resources\Budgets\BudgetResource;
use App\Filament\App\Resources\Categories\CategoryResource;
use App\Filament\App\Resources\SavingGoals\SavingGoalResource;
use App\Filament\App\Resources\Transactions\TransactionResource;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AppPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('app')
            ->path('app')
            ->login()
            ->brandName('Keuangan')
            ->tenant(Household::class, 'id', 'household')
            ->colors([
                'primary' => Color::Emerald,
            ])
            ->resources([
                AccountResource::class,
                CategoryResource::class,
                TransactionResource::class,
                BudgetResource::class,
                SavingGoalResource::class,
            ])
            ->discoverResources(in: app_path('Filament/App/Resources'), for: 'App\Filament\App\Resources')
            ->discoverPages(in: app_path('Filament/App/Pages'), for: 'App\Filament\App\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/App/Widgets'), for: 'App\Filament\App\Widgets')
            ->widgets([
                BalanceOverview::class,
                CashflowChart::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
