<?php

/**
 * Membership - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Membership\Support;

use Contensio\Membership\Models\Membership;
use Illuminate\Support\Facades\DB;

class AccessChecker
{
    /**
     * Whether the content item has any membership restriction set.
     */
    public static function isRestricted(int $contentId): bool
    {
        return DB::table('contensio_meta')
            ->where('metable_type', 'content')
            ->where('metable_id', $contentId)
            ->where('meta_key', 'membership_required')
            ->exists();
    }

    /**
     * Required tier slugs for this content. Returns 'any' or array of slugs.
     * Returns null if no restriction.
     */
    public static function getRequired(int $contentId): string|null
    {
        return DB::table('contensio_meta')
            ->where('metable_type', 'content')
            ->where('metable_id', $contentId)
            ->where('meta_key', 'membership_required')
            ->value('meta_value');
    }

    /**
     * How many preview paragraphs to show before paywall for this content.
     */
    public static function getPreviewParagraphs(int $contentId): int
    {
        $value = DB::table('contensio_meta')
            ->where('metable_type', 'content')
            ->where('metable_id', $contentId)
            ->where('meta_key', 'membership_preview_paragraphs')
            ->value('meta_value');

        return $value !== null ? max(0, (int) $value) : MembershipConfig::previewParagraphs();
    }

    /**
     * Whether the currently authenticated user has access to the given content.
     */
    public static function canAccess(int $contentId): bool
    {
        $required = static::getRequired($contentId);

        if ($required === null) return true;  // Not restricted

        $userId = auth()->id();
        if (! $userId) return false;           // Not logged in

        $query = Membership::active()->where('user_id', $userId);

        // 'any' = any active paid membership
        if ($required === 'any') {
            return $query->whereHas('tier', fn ($q) => $q->where('price_cents', '>', 0))->exists();
        }

        // Specific tier slugs (comma-separated)
        $slugs = array_map('trim', explode(',', $required));

        return $query->whereHas('tier', fn ($q) => $q->whereIn('slug', $slugs))->exists();
    }

    /**
     * Save a restriction on a content item.
     */
    public static function setRestriction(int $contentId, string $required, int $previewParagraphs): void
    {
        DB::table('contensio_meta')->updateOrInsert(
            [
                'metable_type' => 'content',
                'metable_id'   => $contentId,
                'meta_key'     => 'membership_required',
            ],
            [
                'meta_value' => $required,
                'plugin'     => 'contensio/plugin-membership',
            ]
        );

        DB::table('contensio_meta')->updateOrInsert(
            [
                'metable_type' => 'content',
                'metable_id'   => $contentId,
                'meta_key'     => 'membership_preview_paragraphs',
            ],
            [
                'meta_value' => (string) $previewParagraphs,
                'plugin'     => 'contensio/plugin-membership',
            ]
        );
    }

    /**
     * Remove all membership restrictions from a content item.
     */
    public static function removeRestriction(int $contentId): void
    {
        DB::table('contensio_meta')
            ->where('metable_type', 'content')
            ->where('metable_id', $contentId)
            ->whereIn('meta_key', ['membership_required', 'membership_preview_paragraphs'])
            ->delete();
    }
}
