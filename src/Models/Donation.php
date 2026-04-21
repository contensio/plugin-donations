<?php

/**
 * Donations - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Donations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    protected $table = 'contensio_donations';

    protected $fillable = [
        'campaign_id', 'amount', 'currency', 'frequency',
        'payment_method', 'payment_id', 'subscription_id', 'status',
        'donor_name', 'donor_email', 'donor_message', 'is_anonymous',
    ];

    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(DonationCampaign::class, 'campaign_id');
    }

    public function formattedAmount(): string
    {
        return number_format($this->amount / 100, 2);
    }

    public function displayDonor(): string
    {
        if ($this->is_anonymous) {
            return 'Anonymous';
        }
        return $this->donor_name ?: 'Anonymous';
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'completed' => 'bg-green-50 text-green-700 border border-green-200',
            'pending'   => 'bg-yellow-50 text-yellow-700 border border-yellow-200',
            'failed'    => 'bg-red-50 text-red-700 border border-red-200',
            'refunded'  => 'bg-gray-100 text-gray-500 border border-gray-200',
            default     => 'bg-gray-100 text-gray-500 border border-gray-200',
        };
    }
}
