<?php

/**
 * Membership - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Membership\Support;

use Contensio\Membership\Models\MembershipTier;

class PaywallRenderer
{
    /**
     * Called via the contensio/content/body filter.
     * Returns full HTML if access is granted, otherwise preview + paywall block.
     */
    public static function apply(string $html, $content): string
    {
        try {
            if (! isset($content->id)) return $html;

            if (! AccessChecker::isRestricted($content->id)) return $html;

            if (AccessChecker::canAccess($content->id)) return $html;

            $previewN = AccessChecker::getPreviewParagraphs($content->id);
            $preview  = $previewN > 0 ? static::extractParagraphs($html, $previewN) : '';

            $tiers   = MembershipTier::active()->ordered()->get();
            $paywall = view('contensio-membership::partials.paywall', compact('tiers'))->render();

            return $preview . $paywall;
        } catch (\Throwable) {
            return $html;
        }
    }

    /**
     * Return the first N complete paragraphs from an HTML string.
     */
    private static function extractParagraphs(string $html, int $n): string
    {
        $pos = 0;

        for ($i = 0; $i < $n; $i++) {
            $found = stripos($html, '</p>', $pos);
            if ($found === false) return $html; // Fewer paragraphs than requested - show all
            $pos = $found + 4;
        }

        return substr($html, 0, $pos);
    }
}
