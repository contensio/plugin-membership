<?php

/**
 * Membership - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

return [

    // Admin
    'admin' => [
        'members'       => 'Members',
        'no_members'    => 'No members yet.',
        'no_restricted' => 'No restricted content yet.',
        'edit_tier'     => 'Edit Plan',
        'new_tier'      => 'New Plan',
    ],

    // Tier form
    'tier' => [
        'name'              => 'Plan name',
        'slug'              => 'Slug',
        'description'       => 'Description',
        'features'          => 'Features',
        'features_hint'     => 'One feature per line. These will be displayed on the pricing page.',
        'interval'          => 'Billing interval',
        'stripe_price_id'   => 'Stripe Price ID',
        'stripe_price_hint' => 'Copy the Price ID from your Stripe dashboard (e.g. price_…).',
        'is_active'         => 'Active',
        'is_featured'       => 'Featured (highlight on pricing page)',
    ],

    // Settings
    'settings' => [
        'stripe_section'    => 'Stripe',
        'stripe_hint'       => 'Add your Stripe API keys to enable subscription payments. Test keys start with pk_test_ / sk_test_.',
        'webhook_hint'      => 'Set up a webhook in Stripe pointing to :url.',
        'general_section'   => 'General',
        'preview_paragraphs'=> 'Default preview paragraphs',
        'preview_hint'      => 'Number of paragraphs shown to non-members before the paywall.',
        'pricing_title'     => 'Pricing page title',
    ],

    // Content access
    'content_access' => [
        'search_content'    => 'Search by title…',
        'required_tier'     => 'Required membership',
        'any_paid'          => 'Any paid plan',
        'preview_paragraphs'=> 'Preview paragraphs',
        'preview_hint'      => 'How many paragraphs non-members can read before the paywall appears.',
        'add_restriction'   => 'Add restriction',
    ],

    // Paywall overlay
    'paywall' => [
        'title'          => 'This content is for members only',
        'subtitle'       => 'Choose a plan below to unlock full access.',
        'get_plan'       => 'Get :name',
        'already_member' => 'Already a member?',
        'sign_in'        => 'Sign in to your account',
    ],

    // Public pricing page
    'pricing' => [
        'title'        => 'Membership Plans',
        'subtitle'     => 'Choose the plan that works best for you.',
        'popular'      => 'Most popular',
        'current_plan' => 'Your current plan',
        'get_free'     => 'Get started — it\'s free',
        'get_started'  => 'Get started',
        'no_plans'     => 'No plans available yet.',
    ],

    // Member account page
    'account' => [
        'title'              => 'My Membership',
        'your_plan'          => 'Your plan',
        'manage_billing'     => 'Manage billing',
        'cancel'             => 'Cancel membership',
        'cancel_confirm'     => 'Cancel your membership? You will keep access until the end of the current period.',
        'no_membership'      => 'No active membership',
        'no_membership_hint' => 'You don\'t have an active membership yet. Choose a plan to get started.',
        'view_plans'         => 'View plans',
    ],

    // Success page
    'success' => [
        'title'      => 'Welcome aboard!',
        'message'    => 'Your membership has been activated. You now have access to all member-only content.',
        'my_account' => 'My account',
        'go_home'    => 'Go to homepage',
    ],

    // Cancel / abandoned checkout page
    'cancel' => [
        'title'      => 'Checkout cancelled',
        'message'    => 'No charges were made. You can choose a plan any time.',
        'view_plans' => 'View plans',
        'go_home'    => 'Go to homepage',
    ],

];
