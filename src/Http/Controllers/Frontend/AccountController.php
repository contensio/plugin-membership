<?php

/**
 * Membership - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Membership\Http\Controllers\Frontend;

use Contensio\Membership\Models\Membership;
use Contensio\Membership\Support\MembershipConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class AccountController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $membership = Membership::where('user_id', auth()->id())
            ->with('tier')
            ->latest()
            ->first();

        return view('contensio-membership::public.account', compact('membership'));
    }

    /**
     * Redirect to Stripe Customer Portal for self-service billing management.
     * Handles: update card, cancel, view invoices.
     */
    public function billingPortal(Request $request)
    {
        $membership = Membership::where('user_id', auth()->id())
            ->whereNotNull('stripe_customer_id')
            ->latest()
            ->firstOrFail();

        try {
            \Stripe\Stripe::setApiKey(MembershipConfig::stripeSecretKey());

            $session = \Stripe\BillingPortal\Session::create([
                'customer'   => $membership->stripe_customer_id,
                'return_url' => route('contensio-membership.public.account'),
            ]);

            return redirect($session->url);
        } catch (\Throwable $e) {
            Log::error('Membership: Stripe portal failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Unable to open billing portal. Please try again.');
        }
    }

    /**
     * Cancel subscription directly (without going to Stripe portal).
     * Cancels at end of current billing period.
     */
    public function cancelSubscription(Request $request)
    {
        $membership = Membership::where('user_id', auth()->id())
            ->active()
            ->firstOrFail();

        if ($membership->stripe_subscription_id) {
            try {
                \Stripe\Stripe::setApiKey(MembershipConfig::stripeSecretKey());

                // Cancel at period end (not immediately)
                \Stripe\Subscription::update($membership->stripe_subscription_id, [
                    'cancel_at_period_end' => true,
                ]);

                $membership->update(['status' => 'canceled', 'canceled_at' => now()]);
            } catch (\Throwable $e) {
                Log::error('Membership: Cancel failed', ['error' => $e->getMessage()]);
                return back()->with('error', 'Unable to cancel subscription. Please try again.');
            }
        } else {
            // Non-Stripe (free or lifetime) - cancel directly
            $membership->update(['status' => 'canceled', 'canceled_at' => now()]);
        }

        return back()->with('success', 'Your subscription has been canceled.');
    }
}
