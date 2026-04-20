@extends('contensio::admin.layout')
@section('title', 'Membership - Settings')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('contensio-membership.tiers.index') }}"
       class="text-gray-400 hover:text-gray-600 transition-colors"><i class="bi bi-arrow-left text-lg"></i></a>
    <h1 class="text-xl font-semibold text-gray-900">Membership - Settings</h1>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

<form action="{{ route('contensio-membership.settings.update') }}" method="POST" class="max-w-2xl space-y-6">
    @csrf

    {{-- Stripe --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-credit-card text-gray-400"></i>
            {{ __('contensio-membership::contensio-membership.settings.stripe_section') }}
        </h2>
        <p class="text-sm text-gray-500">{{ __('contensio-membership::contensio-membership.settings.stripe_hint') }}</p>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Stripe Publishable Key</label>
            <input type="text" name="stripe_public_key" maxlength="200"
                   value="{{ old('stripe_public_key', $settings['stripe_public_key'] ?? '') }}"
                   placeholder="pk_live_..."
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Stripe Secret Key</label>
            <input type="password" name="stripe_secret_key" maxlength="200"
                   value="{{ old('stripe_secret_key', $settings['stripe_secret_key'] ?? '') }}"
                   placeholder="sk_live_..." autocomplete="new-password"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Stripe Webhook Secret</label>
            <input type="password" name="stripe_webhook_secret" maxlength="200"
                   value="{{ old('stripe_webhook_secret', $settings['stripe_webhook_secret'] ?? '') }}"
                   placeholder="whsec_..." autocomplete="new-password"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
            <p class="mt-1 text-xs text-gray-400">
                {!! __('contensio-membership::contensio-membership.settings.webhook_hint', [
                    'url' => '<code class="bg-gray-100 px-1 rounded">' . e($webhookUrl) . '</code>'
                ]) !!}
                <br>Subscribe to: <code class="bg-gray-100 px-1 rounded text-xs">checkout.session.completed, customer.subscription.updated, customer.subscription.deleted, invoice.payment_failed</code>
            </p>
        </div>
    </div>

    {{-- General --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-sliders text-gray-400"></i>
            {{ __('contensio-membership::contensio-membership.settings.general_section') }}
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Default Currency</label>
                <input type="text" name="default_currency" maxlength="3"
                       value="{{ old('default_currency', $settings['default_currency'] ?? 'USD') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm uppercase focus:ring-2 focus:ring-ember-400 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    {{ __('contensio-membership::contensio-membership.settings.preview_paragraphs') }}
                </label>
                <input type="number" name="preview_paragraphs" min="0" max="20"
                       value="{{ old('preview_paragraphs', $settings['preview_paragraphs'] ?? 3) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                <p class="mt-1 text-xs text-gray-400">{{ __('contensio-membership::contensio-membership.settings.preview_hint') }}</p>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    {{ __('contensio-membership::contensio-membership.settings.pricing_title') }}
                </label>
                <input type="text" name="pricing_title" maxlength="200"
                       value="{{ old('pricing_title', $settings['pricing_title'] ?? 'Membership Plans') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
            </div>
        </div>
    </div>

    <button type="submit"
            class="px-5 py-2.5 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
        Save Settings
    </button>
</form>
@endsection
