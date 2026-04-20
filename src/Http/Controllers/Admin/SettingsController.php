<?php

/**
 * Membership - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Membership\Http\Controllers\Admin;

use Contensio\Membership\Support\MembershipConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        $settings   = MembershipConfig::all();
        $webhookUrl = url('/membership/webhook');

        return view('contensio-membership::admin.settings', compact('settings', 'webhookUrl'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'stripe_public_key'     => 'nullable|string|max:200',
            'stripe_secret_key'     => 'nullable|string|max:200',
            'stripe_webhook_secret' => 'nullable|string|max:200',
            'default_currency'      => 'nullable|string|size:3',
            'preview_paragraphs'    => 'nullable|integer|min:0|max:20',
            'pricing_title'         => 'nullable|string|max:200',
        ]);

        MembershipConfig::save([
            'stripe_public_key'     => trim($request->input('stripe_public_key', '')),
            'stripe_secret_key'     => trim($request->input('stripe_secret_key', '')),
            'stripe_webhook_secret' => trim($request->input('stripe_webhook_secret', '')),
            'default_currency'      => strtoupper(trim($request->input('default_currency', 'USD'))),
            'preview_paragraphs'    => (int) $request->input('preview_paragraphs', 3),
            'pricing_title'         => strip_tags(trim($request->input('pricing_title', 'Membership Plans'))),
        ]);

        return back()->with('success', __('contensio-membership::contensio-membership.settings.saved'));
    }
}
