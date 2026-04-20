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
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Membership extends Model
{
    protected $table = 'contensio_memberships';

    protected $fillable = [
        'user_id', 'email', 'name', 'tier_id', 'status',
        'stripe_customer_id', 'stripe_subscription_id', 'stripe_price_id',
        'current_period_start', 'current_period_end',
        'canceled_at', 'trial_ends_at',
    ];

    protected $casts = [
        'current_period_start' => 'datetime',
        'current_period_end'   => 'datetime',
        'canceled_at'          => 'datetime',
        'trial_ends_at'        => 'datetime',
    ];

    const STATUS_ACTIVE   = 'active';
    const STATUS_CANCELED = 'canceled';
    const STATUS_PAST_DUE = 'past_due';
    const STATUS_TRIALING = 'trialing';
    const STATUS_EXPIRED  = 'expired';
    const STATUS_PENDING  = 'pending';

    // ── Relations ──────────────────────────────────────────────────────────

    public function tier(): BelongsTo
    {
        return $this->belongsTo(MembershipTier::class, 'tier_id');
    }

    // ── Scopes ─────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->whereIn('status', [self::STATUS_ACTIVE, self::STATUS_TRIALING]);
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    public function isActive(): bool
    {
        return in_array($this->status, [self::STATUS_ACTIVE, self::STATUS_TRIALING]);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE   => 'bg-green-50 text-green-700 border border-green-200',
            self::STATUS_TRIALING => 'bg-blue-50 text-blue-700 border border-blue-200',
            self::STATUS_CANCELED => 'bg-gray-50 text-gray-600 border border-gray-200',
            self::STATUS_PAST_DUE => 'bg-red-50 text-red-700 border border-red-200',
            self::STATUS_EXPIRED  => 'bg-amber-50 text-amber-700 border border-amber-200',
            default               => 'bg-gray-50 text-gray-500 border border-gray-200',
        };
    }
}
