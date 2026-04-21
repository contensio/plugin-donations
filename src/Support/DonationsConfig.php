<?php

/**
 * Donations - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Donations\Support;

use Contensio\Support\PluginOptions;

class DonationsConfig
{
    private const PLUGIN = 'contensio/plugin-donations';

    public static function all(): array
    {
        return PluginOptions::get(self::PLUGIN) ?? [];
    }

    public static function pageSlug(): string
    {
        return self::all()['page_slug'] ?? 'donate';
    }

    public static function stripeKey(): ?string
    {
        return self::all()['stripe_key'] ?? null;
    }

    public static function stripeSecret(): ?string
    {
        return self::all()['stripe_secret'] ?? null;
    }

    public static function stripeEnabled(): bool
    {
        return ! empty(self::stripeKey()) && ! empty(self::stripeSecret());
    }

    public static function paypalClientId(): ?string
    {
        return self::all()['paypal_client_id'] ?? null;
    }

    public static function paypalSecret(): ?string
    {
        return self::all()['paypal_secret'] ?? null;
    }

    public static function paypalMode(): string
    {
        return self::all()['paypal_mode'] ?? 'sandbox';
    }

    public static function paypalEnabled(): bool
    {
        return ! empty(self::paypalClientId()) && ! empty(self::paypalSecret());
    }

    public static function save(array $data): void
    {
        PluginOptions::save(self::PLUGIN, $data);
    }
}
