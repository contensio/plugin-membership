@extends('contensio::admin.layout')
@section('title', $tier->exists
    ? __('contensio-membership::contensio-membership.admin.edit_tier')
    : __('contensio-membership::contensio-membership.admin.new_tier'))

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('contensio-membership.tiers.index') }}"
       class="text-gray-400 hover:text-gray-600 transition-colors">
        <i class="bi bi-arrow-left text-lg"></i>
    </a>
    <h1 class="text-xl font-semibold text-gray-900">
        {{ $tier->exists
            ? __('contensio-membership::contensio-membership.admin.edit_tier')
            : __('contensio-membership::contensio-membership.admin.new_tier') }}
    </h1>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form action="{{ $tier->exists
    ? route('contensio-membership.tiers.update', $tier->id)
    : route('contensio-membership.tiers.store') }}"
    method="POST">
    @csrf
    @if($tier->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('contensio-membership::contensio-membership.tier.name') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $tier->name) }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('contensio-membership::contensio-membership.tier.slug') }}
                    </label>
                    <input type="text" name="slug" value="{{ old('slug', $tier->slug) }}"
                           placeholder="auto-generated"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('contensio-membership::contensio-membership.tier.description') }}
                    </label>
                    <textarea name="description" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">{{ old('description', $tier->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('contensio-membership::contensio-membership.tier.features') }}
                    </label>
                    <textarea name="features_raw" rows="6"
                              placeholder="Full access to all articles&#10;Monthly newsletter&#10;Exclusive Q&amp;A sessions"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">{{ old('features_raw', implode("\n", $tier->features ?? [])) }}</textarea>
                    <p class="mt-1 text-xs text-gray-400">{{ __('contensio-membership::contensio-membership.tier.features_hint') }}</p>
                </div>

            </div>
        </div>

        <div class="space-y-5">

            <div class="bg-white border border-gray-200 rounded-xl p-5 space-y-4">
                <h3 class="text-sm font-semibold text-gray-900">Pricing</h3>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('contensio-membership::contensio-membership.tier.interval') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="interval" id="interval_select"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                        <option value="month"    {{ old('interval', $tier->interval) === 'month'    ? 'selected' : '' }}>Monthly</option>
                        <option value="year"     {{ old('interval', $tier->interval) === 'year'     ? 'selected' : '' }}>Yearly</option>
                        <option value="lifetime" {{ old('interval', $tier->interval) === 'lifetime' ? 'selected' : '' }}>One-time (lifetime)</option>
                        <option value="free"     {{ old('interval', $tier->interval) === 'free'     ? 'selected' : '' }}>Free</option>
                    </select>
                </div>

                <div id="price_fields">
                    <div class="flex gap-3">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                            <input type="number" name="price" step="0.01" min="0"
                                   value="{{ old('price', $tier->price_cents ? $tier->price_cents / 100 : '') }}"
                                   placeholder="0.00"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                        </div>
                        <div class="w-20">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Currency</label>
                            <input type="text" name="currency" maxlength="3"
                                   value="{{ old('currency', $tier->currency ?? 'USD') }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm uppercase focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                        </div>
                    </div>

                    <div class="mt-3" id="stripe_price_field">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('contensio-membership::contensio-membership.tier.stripe_price_id') }}
                        </label>
                        <input type="text" name="stripe_price_id"
                               value="{{ old('stripe_price_id', $tier->stripe_price_id) }}"
                               placeholder="price_..."
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                        <p class="mt-1 text-xs text-gray-400">{{ __('contensio-membership::contensio-membership.tier.stripe_price_hint') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-5 space-y-3">
                <h3 class="text-sm font-semibold text-gray-900">Options</h3>

                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1"
                           {{ old('is_active', $tier->is_active ?? true) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-ember-500 focus:ring-ember-400">
                    <span class="text-sm text-gray-700">{{ __('contensio-membership::contensio-membership.tier.is_active') }}</span>
                </label>

                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1"
                           {{ old('is_featured', $tier->is_featured) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-ember-500 focus:ring-ember-400">
                    <span class="text-sm text-gray-700">{{ __('contensio-membership::contensio-membership.tier.is_featured') }}</span>
                </label>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sort order</label>
                    <input type="number" name="sort_order" min="0"
                           value="{{ old('sort_order', $tier->sort_order ?? 0) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                </div>
            </div>

            <button type="submit"
                    class="w-full px-4 py-2.5 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
                Save Plan
            </button>
        </div>
    </div>
</form>

<script>
document.getElementById('interval_select').addEventListener('change', function () {
    const priceFields = document.getElementById('price_fields');
    const stripeField = document.getElementById('stripe_price_field');
    priceFields.style.display = this.value === 'free' ? 'none' : 'block';
    stripeField.style.display = this.value === 'lifetime' ? 'none' : 'block';
});
document.getElementById('interval_select').dispatchEvent(new Event('change'));
</script>
@endsection
