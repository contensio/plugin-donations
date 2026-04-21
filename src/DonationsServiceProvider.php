<?php

/**
 * Donations - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Donations;

use Contensio\Donations\Widgets\DonationWidget;
use Contensio\Support\Hook;
use Contensio\Support\WidgetRegistry;
use Illuminate\Support\ServiceProvider;

class DonationsServiceProvider extends ServiceProvider
{
    protected string $ns = 'contensio-donations';

    public function register(): void {}

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', $this->ns);
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadTranslationsFrom(__DIR__ . '/../lang', $this->ns);

        $this->loadRoutesFrom(__DIR__ . '/../routes/admin.php');

        $this->app->booted(function () {
            $this->loadRoutesFrom(__DIR__ . '/../routes/public.php');
        });

        // Register the donation widget
        WidgetRegistry::register($this->ns . '-box', DonationWidget::class);

        // Settings hub card
        Hook::add('contensio/admin/settings-cards', function () {
            return view($this->ns . '::partials.settings-hub-card')->render();
        });
    }

    public function onInstall(): void {}
    public function onEnable(): void {}
    public function onDisable(): void {}
    public function onUninstall(): void {}
}
