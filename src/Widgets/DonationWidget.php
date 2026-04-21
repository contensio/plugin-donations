<?php

/**
 * Donations - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Donations\Widgets;

use Contensio\Contracts\WidgetInterface;

class DonationWidget implements WidgetInterface
{
    public function label(): string
    {
        return 'Donation Box';
    }

    public function icon(): string
    {
        return 'bi-heart';
    }

    public function description(): string
    {
        return 'Displays a donation campaign with goal thermometer and donate button.';
    }

    public function configSchema(): array
    {
        return [
            'campaign_id' => [
                'type'    => 'number',
                'label'   => 'Campaign ID',
                'default' => null,
            ],
            'title' => [
                'type'    => 'text',
                'label'   => 'Custom Title (leave blank for campaign title)',
                'default' => '',
            ],
            'show_goal' => [
                'type'    => 'checkbox',
                'label'   => 'Show goal thermometer',
                'default' => true,
            ],
            'show_donors' => [
                'type'    => 'checkbox',
                'label'   => 'Show recent donors',
                'default' => true,
            ],
            'donor_count' => [
                'type'    => 'number',
                'label'   => 'Number of donors to show',
                'default' => 5,
                'min'     => 1,
                'max'     => 20,
            ],
        ];
    }

    public function render(array $config): string
    {
        return view('contensio-donations::widgets.donation-box', compact('config'))->render();
    }
}
