<?php

/**
 * Membership - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Membership\Support;

use Contensio\Support\PluginOptions;

class MembershipConfig
{
    private const PLUGIN = 'contensio/plugin-membership';

    private static ?array $cache = null;

    public static function all(): array
    {
        if (static::$cache === null) {
            try {
                static::$cache = PluginOptions::get(static::PLUGIN) ?? [];
            } catch (\Throwable) {
                static::$cache = [];
            }
        }
        return static::$cache;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::all()[$key] ?? $default;
    }

    public static function save(array $data): void
    {
        static::$cache = null;
        PluginOptions::save(static::PLUGIN, $data);
    }

    public static function flush(): void
    {
        static::$cache = null;
    }

    // ── Typed accessors ────────────────────────────────────────────────────

    public static function stripePublicKey(): string
    {
        return (string) static::get('stripe_public_key', '');
    }

    public static function stripeSecretKey(): string
    {
        return (string) static::get('stripe_secret_key', '');
    }

    public static function stripeWebhookSecret(): string
    {
        return (string) static::get('stripe_webhook_secret', '');
    }

    public static function currency(): string
    {
        return strtoupper((string) static::get('default_currency', 'USD'));
    }

    public static function previewParagraphs(): int
    {
        return max(0, (int) static::get('preview_paragraphs', 3));
    }

    public static function pricingTitle(): string
    {
        return (string) static::get('pricing_title', 'Membership Plans');
    }

    public static function isConfigured(): bool
    {
        return static::stripeSecretKey() !== '';
    }
}
