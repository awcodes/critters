<?php

declare(strict_types=1);

namespace Workbench\App\Providers\Filament;

use Awcodes\Critters\CrittersPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Assets\Theme;
use Filament\Support\Icons\Heroicon;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Workbench\App\Filament\Demo\Dashboard;
use Workbench\App\Filament\Pages\Auth\Login;

/**
 * A realistic panel for documentation screenshots and share cards (see focus.php). The browser tests use the
 * other panels, so this one can change freely for presentation.
 */
class DemoPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('demo')
            ->path('demo')
            ->brandName('Acme')
            ->login(Login::class)
            ->spa()
            ->plugins([
                CrittersPlugin::make(),
            ])
            ->theme(Theme::make('workbench')->html(
                fn (): string => route('workbench.theme'),
            ))
            ->pages([
                Dashboard::class,
            ])
            // Navigation for the screenshots only; these items don't lead anywhere.
            ->navigationItems(collect([
                'Orders' => Heroicon::OutlinedShoppingBag,
                'Customers' => Heroicon::OutlinedUsers,
                'Products' => Heroicon::OutlinedCube,
                'Reports' => Heroicon::OutlinedChartBar,
                'Settings' => Heroicon::OutlinedCog6Tooth,
            ])->map(fn (Heroicon $icon, string $label): NavigationItem => NavigationItem::make($label)->icon($icon)->url('#'))->values()->all())
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                $this->csrfMiddleware(),
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }

    /**
     * @return class-string
     */
    private function csrfMiddleware(): string
    {
        // PreventRequestForgery replaced VerifyCsrfToken in Laravel 13. Laravel 12 rows
        // in the CI matrix don't have it yet, so fall back there, as Filament's own panel
        // generator does.
        return class_exists(PreventRequestForgery::class)
            ? PreventRequestForgery::class
            : VerifyCsrfToken::class;
    }
}
