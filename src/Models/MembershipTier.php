<?php

/**
 * Membership - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Membership\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MembershipTier extends Model
{
    protected $table = 'contensio_membership_tiers';

    protected $fillable = [
        'name', 'slug', 'description', 'price_cents', 'currency',
        'interval', 'stripe_price_id', 'features',
        'is_active', 'is_featured', 'sort_order',
    ];

    protected $casts = [
        'price_cents' => 'integer',
        'features'    => 'array',
        'is_active'   => 'boolean',
        'is_featured' => 'boolean',
        'sort_order'  => 'integer',
    ];

    const INTERVAL_MONTH    = 'month';
    const INTERVAL_YEAR     = 'year';
    const INTERVAL_LIFETIME = 'lifetime';
    const INTERVAL_FREE     = 'free';

    // ── Relations ──────────────────────────────────────────────────────────

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class, 'tier_id');
    }

    // ── Scopes ─────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('price_cents');
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    public function isFree(): bool
    {
        return $this->price_cents === 0;
    }

    public function isRecurring(): bool
    {
        return in_array($this->interval, [self::INTERVAL_MONTH, self::INTERVAL_YEAR]);
    }

    public function formattedPrice(): string
    {
        if ($this->isFree()) return __('contensio-membership::contensio-membership.pricing.free');

        $price = '$' . number_format($this->price_cents / 100, 2);

        return match ($this->interval) {
            self::INTERVAL_MONTH    => $price . ' ' . __('contensio-membership::contensio-membership.pricing.per_month'),
            self::INTERVAL_YEAR     => $price . ' ' . __('contensio-membership::contensio-membership.pricing.per_year'),
            self::INTERVAL_LIFETIME => $price . ' ' . __('contensio-membership::contensio-membership.pricing.lifetime'),
            default                 => $price,
        };
    }

    public function intervalLabel(): string
    {
        return match ($this->interval) {
            self::INTERVAL_MONTH    => __('contensio-membership::contensio-membership.tier.interval_month'),
            self::INTERVAL_YEAR     => __('contensio-membership::contensio-membership.tier.interval_year'),
            self::INTERVAL_LIFETIME => __('contensio-membership::contensio-membership.tier.interval_lifetime'),
            self::INTERVAL_FREE     => __('contensio-membership::contensio-membership.tier.interval_free'),
            default                 => ucfirst($this->interval),
        };
    }

    public function activeMemberCount(): int
    {
        return $this->memberships()->where('status', 'active')->count();
    }
}
