@extends('contensio::admin.layout')
@section('title', $member->name)

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('contensio-membership.members.index') }}"
       class="text-gray-400 hover:text-gray-600 transition-colors">
        <i class="bi bi-arrow-left text-lg"></i>
    </a>
    <h1 class="text-xl font-semibold text-gray-900">{{ $member->name }}</h1>
    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $member->statusBadgeClass() }}">
        {{ ucfirst(str_replace('_', ' ', $member->status)) }}
    </span>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">{{ session('error') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4 text-sm">
            <h2 class="font-semibold text-gray-900 mb-4">Membership Details</h2>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Name</div>
                    <div class="text-gray-900">{{ $member->name }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Email</div>
                    <div class="text-gray-900 break-all">{{ $member->email }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Plan</div>
                    <div class="text-gray-900">{{ $member->tier?->name ?? 'Unknown plan' }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Interval</div>
                    <div class="text-gray-900">{{ $member->tier?->intervalLabel() ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Current period start</div>
                    <div class="text-gray-900">{{ $member->current_period_start?->format('M d, Y') ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Current period end</div>
                    <div class="text-gray-900">
                        {{ $member->current_period_end?->format('M d, Y') ?? ($member->tier?->interval === 'lifetime' ? 'Lifetime' : '-') }}
                    </div>
                </div>
                @if($member->canceled_at)
                <div>
                    <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Canceled at</div>
                    <div class="text-gray-900">{{ $member->canceled_at->format('M d, Y H:i') }}</div>
                </div>
                @endif
                <div>
                    <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Joined</div>
                    <div class="text-gray-900">{{ $member->created_at->format('M d, Y H:i') }}</div>
                </div>
            </div>

            @if($member->stripe_customer_id || $member->stripe_subscription_id)
            <div class="pt-4 border-t border-gray-100 space-y-3">
                @if($member->stripe_customer_id)
                <div>
                    <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Stripe Customer</div>
                    <div class="font-mono text-xs text-gray-600">{{ $member->stripe_customer_id }}</div>
                </div>
                @endif
                @if($member->stripe_subscription_id)
                <div>
                    <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Stripe Subscription</div>
                    <div class="font-mono text-xs text-gray-600">{{ $member->stripe_subscription_id }}</div>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>

    <div class="space-y-4">
        @if($member->isActive())
        <div class="bg-white border border-gray-200 rounded-xl p-5 space-y-3">
            <h3 class="text-sm font-semibold text-gray-900">Actions</h3>
            <form action="{{ route('contensio-membership.members.cancel', $member->id) }}" method="POST"
                  onsubmit="return confirm('Cancel this membership? The member will lose access.')">
                @csrf
                <button type="submit"
                        class="w-full px-4 py-2 border border-red-200 text-red-600 text-sm font-medium rounded-lg hover:bg-red-50 transition-colors">
                    Cancel membership
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
