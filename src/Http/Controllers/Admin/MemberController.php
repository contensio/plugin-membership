<?php

/**
 * Membership - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Membership\Http\Controllers\Admin;

use Contensio\Membership\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Membership::with('tier')->orderByDesc('created_at');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', '%' . $search . '%')
                  ->orWhere('name', 'like', '%' . $search . '%');
            });
        }

        $members = $query->paginate(30)->withQueryString();

        $stats = [
            'total'    => Membership::count(),
            'active'   => Membership::whereIn('status', ['active', 'trialing'])->count(),
            'canceled' => Membership::where('status', 'canceled')->count(),
            'past_due' => Membership::where('status', 'past_due')->count(),
        ];

        return view('contensio-membership::admin.members.index', compact('members', 'stats'));
    }

    public function show(int $id)
    {
        $member = Membership::with('tier')->findOrFail($id);

        return view('contensio-membership::admin.members.show', compact('member'));
    }

    public function cancel(int $id)
    {
        $member = Membership::findOrFail($id);

        if (! $member->isActive()) {
            return back()->with('error', 'Only active memberships can be canceled.');
        }

        // Cancel in Stripe if subscription-based
        if ($member->stripe_subscription_id) {
            try {
                \Stripe\Stripe::setApiKey(\Contensio\Membership\Support\MembershipConfig::stripeSecretKey());
                \Stripe\Subscription::cancel($member->stripe_subscription_id);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Membership: Stripe cancel failed', [
                    'id'    => $id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $member->update([
            'status'      => 'canceled',
            'canceled_at' => now(),
        ]);

        return back()->with('success', 'Membership canceled.');
    }
}
