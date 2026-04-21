<?php

/**
 * Donations - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Donations\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class DonationCampaign extends Model
{
    protected $table = 'contensio_donation_campaigns';

    protected $fillable = [
        'title', 'slug', 'description', 'is_active',
        'goal_amount', 'currency', 'show_goal', 'show_donors',
        'suggested_amounts', 'allow_custom_amount', 'allow_recurring',
        'raised_amount', 'donor_count',
    ];

    protected function casts(): array
    {
        return [
            'is_active'           => 'boolean',
            'show_goal'           => 'boolean',
            'show_donors'         => 'boolean',
            'allow_custom_amount' => 'boolean',
            'allow_recurring'     => 'boolean',
            'suggested_amounts'   => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (empty($model->slug)) {
                $base  = Str::slug($model->title) ?: 'campaign';
                $slug  = $base;
                $count = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $count++;
                }
                $model->slug = $slug;
            }
        });
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class, 'campaign_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Goal progress as percentage (0-100). */
    public function progressPercent(): int
    {
        if (! $this->goal_amount || $this->goal_amount === 0) {
            return 0;
        }
        return min(100, (int) round(($this->raised_amount / $this->goal_amount) * 100));
    }

    /** Format cents to display amount (e.g. 2500 -> "25.00"). */
    public function formattedRaised(): string
    {
        return number_format($this->raised_amount / 100, 2);
    }

    public function formattedGoal(): string
    {
        return $this->goal_amount ? number_format($this->goal_amount / 100, 2) : '0.00';
    }

    /** Currency symbol. */
    public function currencySymbol(): string
    {
        return match (strtoupper($this->currency)) {
            'EUR' => 'EUR',
            'GBP' => 'GBP',
            default => '$',
        };
    }

    /** Recent public donors. */
    public function publicDonors(int $limit = 10)
    {
        return $this->donations()
            ->where('status', 'completed')
            ->where('is_anonymous', false)
            ->whereNotNull('donor_name')
            ->latest()
            ->take($limit)
            ->get(['donor_name', 'amount', 'currency', 'donor_message', 'created_at']);
    }
}
