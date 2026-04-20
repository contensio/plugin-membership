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
use Contensio\Membership\Models\MembershipTier;
use Contensio\Membership\Support\MembershipConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SubscriptionController extends Controller
{
    public function pricing()
    {
        $tiers = MembershipTier::active()->ordered()->get();
        $title = MembershipConfig::pricingTitle();

        // Current user's active membership (if logged in)
        $currentMembership = null;
        if ($userId = auth()->id()) {
            $currentMembership = Membership::active()
                ->where('user_id', $userId)
                ->with('tier')
                ->first();
        }

        return view('contensio-membership::public.pricing', compact('tiers', 'title', 'currentMembership'));
    }

    public function subscribe(Request $request, string $slug)
    {
        if (! auth()->check()) {
            return redirect()->route('login')
                ->with('message', __('contensio-membership::contensio-membership.checkout.login_required'));
        }

        $tier = MembershipTier::active()->where('slug', $slug)->firstOrFail();
        $user = auth()->user();

        // Check for existing active membership
        $existing = Membership::active()->where('user_id', $user->id)->first();
        if ($existing) {
            return redirect()
                ->route('contensio-membership.public.account')
                ->with('message', __('contensio-membership::contensio-membership.checkout.already_active'));
        }

        // Free tier - create membership directly
        if ($tier->isFree()) {
            $this->createFreeMembership($user, $tier);

            return redirect()
                ->route('contensio-membership.public.account')
                ->with('success', __('contensio-membership::contensio-membership.checkout.success_title'));
        }

        if (! MembershipConfig::isConfigured()) {
            abort(503, __('contensio-membership::contensio-membership.checkout.not_configured'));
        }

        // One-time lifetime payment
        if ($tier->interval === 'lifetime') {
            return $this->startOneTimeCheckout($user, $tier);
        }

        // Recurring subscription
        return $this->startSubscriptionCheckout($user, $tier);
    }

    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');
        $membership = null;

        if ($sessionId && auth()->check()) {
            // Membership may not exist yet (webhook hasn't fired) - wait briefly
            $membership = Membership::where('user_id', auth()->id())
                ->whereIn('status', ['active', 'trialing'])
                ->with('tier')
                ->latest()
                ->first();
        }

        return view('contensio-membership::public.success', compact('membership'));
    }

    public function cancel()
    {
        return view('contensio-membership::public.cancel');
    }

    public function webhook(Request $request)
    {
        $webhookSecret = MembershipConfig::stripeWebhookSecret();

        if (! $webhookSecret) {
            return response('Webhook secret not configured', 500);
        }

        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature', '');

        try {
            \Stripe\Stripe::setApiKey(MembershipConfig::stripeSecretKey());
            $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $webhookSecret);
        } catch (\Stripe\Exception\SignatureVerificationException) {
            return response('Invalid signature', 400);
        } catch (\Throwable $e) {
            Log::error('Membership webhook error', ['error' => $e->getMessage()]);
            return response('Error', 400);
        }

        match ($event->type) {
            'checkout.session.completed'        => $this->handleCheckoutCompleted($event->data->object),
            'customer.subscription.updated'     => $this->handleSubscriptionUpdated($event->data->object),
            'customer.subscription.deleted'     => $this->handleSubscriptionDeleted($event->data->object),
            'invoice.payment_failed'            => $this->handlePaymentFailed($event->data->object),
            default                             => null,
        };

        return response('OK', 200);
    }

    // ── Private - Checkout ─────────────────────────────────────────────────

    private function startSubscriptionCheckout($user, MembershipTier $tier)
    {
        try {
            \Stripe\Stripe::setApiKey(MembershipConfig::stripeSecretKey());

            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'mode'                 => 'subscription',
                'customer_email'       => $user->email,
                'line_items'           => [[
                    'price'    => $tier->stripe_price_id,
                    'quantity' => 1,
                ]],
                'success_url'          => route('contensio-membership.public.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'           => route('contensio-membership.public.cancel'),
                'metadata'             => [
                    'user_id' => $user->id,
                    'tier_id' => $tier->id,
                    'tier_slug' => $tier->slug,
                ],
            ]);

            return redirect($session->url);
        } catch (\Throwable $e) {
            Log::error('Membership: Stripe subscription checkout failed', ['error' => $e->getMessage()]);
            abort(500, __('contensio-membership::contensio-membership.checkout.error'));
        }
    }

    private function startOneTimeCheckout($user, MembershipTier $tier)
    {
        try {
            \Stripe\Stripe::setApiKey(MembershipConfig::stripeSecretKey());

            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'mode'                 => 'payment',
                'customer_email'       => $user->email,
                'line_items'           => [[
                    'price_data' => [
                        'currency'     => strtolower($tier->currency),
                        'unit_amount'  => $tier->price_cents,
                        'product_data' => ['name' => $tier->name],
                    ],
                    'quantity'   => 1,
                ]],
                'success_url'          => route('contensio-membership.public.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'           => route('contensio-membership.public.cancel'),
                'metadata'             => [
                    'user_id'   => $user->id,
                    'tier_id'   => $tier->id,
                    'tier_slug' => $tier->slug,
                    'type'      => 'lifetime',
                ],
            ]);

            return redirect($session->url);
        } catch (\Throwable $e) {
            Log::error('Membership: Stripe lifetime checkout failed', ['error' => $e->getMessage()]);
            abort(500, __('contensio-membership::contensio-membership.checkout.error'));
        }
    }

    // ── Private - Webhook handlers ─────────────────────────────────────────

    private function handleCheckoutCompleted(\Stripe\Checkout\Session $session): void
    {
        $userId  = $session->metadata->user_id ?? null;
        $tierId  = $session->metadata->tier_id ?? null;
        $type    = $session->metadata->type ?? 'subscription';

        if (! $userId || ! $tierId) return;

        $tier = MembershipTier::find($tierId);
        if (! $tier) return;

        // Find user by ID in users table
        $user = \Illuminate\Support\Facades\DB::table('users')->where('id', $userId)->first();
        if (! $user) return;

        // Idempotency: skip if already active for this user+tier
        if (Membership::active()->where('user_id', $userId)->exists()) return;

        if ($type === 'lifetime') {
            $membership = Membership::create([
                'user_id'              => $userId,
                'email'                => $user->email,
                'name'                 => $user->name ?? $user->email,
                'tier_id'              => $tier->id,
                'status'               => 'active',
                'stripe_customer_id'   => $session->customer ?? null,
                'current_period_start' => now(),
                'current_period_end'   => null, // Never expires
            ]);
        } else {
            // Subscription - details will come via subscription.updated webhook
            // Set pending here, active once subscription webhook fires
            $membership = Membership::create([
                'user_id'              => $userId,
                'email'                => $user->email,
                'name'                 => $user->name ?? $user->email,
                'tier_id'              => $tier->id,
                'status'               => 'active',
                'stripe_customer_id'   => $session->customer ?? null,
                'stripe_subscription_id' => $session->subscription ?? null,
            ]);
        }

        $this->sendWelcomeEmail($membership, $tier);
    }

    private function handleSubscriptionUpdated(\Stripe\Subscription $subscription): void
    {
        $membership = Membership::where('stripe_subscription_id', $subscription->id)->first();
        if (! $membership) return;

        $status = match ($subscription->status) {
            'active'   => 'active',
            'trialing' => 'trialing',
            'past_due' => 'past_due',
            'canceled' => 'canceled',
            'unpaid'   => 'past_due',
            default    => 'active',
        };

        $membership->update([
            'status'               => $status,
            'current_period_start' => \Carbon\Carbon::createFromTimestamp($subscription->current_period_start),
            'current_period_end'   => \Carbon\Carbon::createFromTimestamp($subscription->current_period_end),
            'canceled_at'          => $subscription->canceled_at ? \Carbon\Carbon::createFromTimestamp($subscription->canceled_at) : null,
        ]);
    }

    private function handleSubscriptionDeleted(\Stripe\Subscription $subscription): void
    {
        Membership::where('stripe_subscription_id', $subscription->id)
            ->update(['status' => 'canceled', 'canceled_at' => now()]);
    }

    private function handlePaymentFailed(\Stripe\Invoice $invoice): void
    {
        if (! $invoice->subscription) return;

        Membership::where('stripe_subscription_id', $invoice->subscription)
            ->update(['status' => 'past_due']);
    }

    // ── Private - Helpers ──────────────────────────────────────────────────

    private function createFreeMembership($user, MembershipTier $tier): void
    {
        Membership::create([
            'user_id' => $user->id,
            'email'   => $user->email,
            'name'    => $user->name ?? $user->email,
            'tier_id' => $tier->id,
            'status'  => 'active',
        ]);
    }

    private function sendWelcomeEmail(Membership $membership, MembershipTier $tier): void
    {
        try {
            Mail::send(
                'contensio-membership::public.email-welcome',
                compact('membership', 'tier'),
                function ($message) use ($membership, $tier) {
                    $message->to($membership->email, $membership->name)
                            ->subject(__('contensio-membership::contensio-membership.email.welcome_subject', [
                                'tier' => $tier->name,
                            ]));
                }
            );
        } catch (\Throwable $e) {
            Log::error('Membership: Failed to send welcome email', ['error' => $e->getMessage()]);
        }
    }
}
