@extends(config('contensio-membership.public_layout', 'contensio::public.layout'))
@section('title', __('contensio-membership::contensio-membership.account.title'))

@section('content')
<div class="contensio-membership-account" style="max-width:640px;margin:0 auto;">

    <h1 style="font-size:1.625rem;font-weight:800;color:#111827;margin:0 0 1.5rem;">
        {{ __('contensio-membership::contensio-membership.account.title') }}
    </h1>

    @if(session('success'))
        <div style="padding:.875rem 1.25rem;background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;border-radius:8px;font-size:.9375rem;margin-bottom:1.25rem;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="padding:.875rem 1.25rem;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;border-radius:8px;font-size:.9375rem;margin-bottom:1.25rem;">
            {{ session('error') }}
        </div>
    @endif

    @if($membership)
    {{-- Active membership card --}}
    <div style="border:1px solid #e5e7eb;border-radius:12px;padding:1.5rem;background:#fff;margin-bottom:1.5rem;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
            <h2 style="font-size:1rem;font-weight:700;color:#111827;margin:0;">
                {{ __('contensio-membership::contensio-membership.account.your_plan') }}
            </h2>
            @php
                $badgeColors = [
                    'active'   => 'background:#dcfce7;color:#15803d;',
                    'trialing' => 'background:#dbeafe;color:#1d4ed8;',
                    'canceled' => 'background:#f3f4f6;color:#374151;',
                    'past_due' => 'background:#fef2f2;color:#991b1b;',
                ];
                $badgeStyle = $badgeColors[$membership->status] ?? 'background:#f3f4f6;color:#374151;';
            @endphp
            <span style="font-size:.75rem;font-weight:600;padding:.25rem .625rem;border-radius:99px;{{ $badgeStyle }}">
                {{ ucfirst(str_replace('_', ' ', $membership->status)) }}
            </span>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;font-size:.9375rem;">
            <div>
                <div style="font-size:.6875rem;text-transform:uppercase;letter-spacing:.05em;color:#9ca3af;margin-bottom:.25rem;">Plan</div>
                <div style="font-weight:600;color:#111827;">{{ $membership->tier?->name ?? '-' }}</div>
            </div>
            <div>
                <div style="font-size:.6875rem;text-transform:uppercase;letter-spacing:.05em;color:#9ca3af;margin-bottom:.25rem;">Billing</div>
                <div style="font-weight:600;color:#111827;">{{ $membership->tier?->intervalLabel() ?? '-' }}</div>
            </div>
            @if($membership->current_period_end)
            <div>
                <div style="font-size:.6875rem;text-transform:uppercase;letter-spacing:.05em;color:#9ca3af;margin-bottom:.25rem;">
                    {{ $membership->status === 'canceled' ? 'Access until' : 'Renews' }}
                </div>
                <div style="font-weight:600;color:#111827;">{{ $membership->current_period_end->format('M d, Y') }}</div>
            </div>
            @elseif($membership->tier?->interval === 'lifetime')
            <div>
                <div style="font-size:.6875rem;text-transform:uppercase;letter-spacing:.05em;color:#9ca3af;margin-bottom:.25rem;">Access</div>
                <div style="font-weight:600;color:#22c55e;">Lifetime</div>
            </div>
            @endif
            <div>
                <div style="font-size:.6875rem;text-transform:uppercase;letter-spacing:.05em;color:#9ca3af;margin-bottom:.25rem;">Member since</div>
                <div style="font-weight:600;color:#111827;">{{ $membership->created_at->format('M d, Y') }}</div>
            </div>
        </div>

        @if($membership->isActive() && $membership->stripe_subscription_id)
        <div style="margin-top:1.25rem;padding-top:1.25rem;border-top:1px solid #f3f4f6;display:flex;gap:.75rem;flex-wrap:wrap;">
            <form action="{{ route('contensio-membership.public.billing-portal') }}" method="POST">
                @csrf
                <button type="submit"
                        style="padding:.5rem 1rem;border:1px solid #e5e7eb;background:#fff;color:#374151;border-radius:8px;font-size:.875rem;font-weight:500;cursor:pointer;">
                    {{ __('contensio-membership::contensio-membership.account.manage_billing') }}
                </button>
            </form>

            @if($membership->status === 'active')
            <form action="{{ route('contensio-membership.public.cancel') }}" method="POST"
                  onsubmit="return confirm('{{ __('contensio-membership::contensio-membership.account.cancel_confirm') }}')">
                @csrf
                <button type="submit"
                        style="padding:.5rem 1rem;border:1px solid #fecaca;background:#fff;color:#dc2626;border-radius:8px;font-size:.875rem;font-weight:500;cursor:pointer;">
                    {{ __('contensio-membership::contensio-membership.account.cancel') }}
                </button>
            </form>
            @endif
        </div>
        @endif
    </div>

    @else
    {{-- No membership --}}
    <div style="border:1px solid #e5e7eb;border-radius:12px;padding:2.5rem;background:#fff;text-align:center;margin-bottom:1.5rem;">
        <div style="font-size:2.5rem;margin-bottom:.75rem;">&#127894;</div>
        <h2 style="font-size:1.125rem;font-weight:700;color:#111827;margin:0 0 .5rem;">
            {{ __('contensio-membership::contensio-membership.account.no_membership') }}
        </h2>
        <p style="color:#6b7280;font-size:.9375rem;margin:0 0 1.25rem;">
            {{ __('contensio-membership::contensio-membership.account.no_membership_hint') }}
        </p>
        <a href="{{ route('contensio-membership.public.pricing') }}"
           style="display:inline-block;padding:.625rem 1.5rem;background:#f97316;color:#fff;border-radius:8px;font-size:.9375rem;font-weight:600;text-decoration:none;">
            {{ __('contensio-membership::contensio-membership.account.view_plans') }}
        </a>
    </div>
    @endif

</div>
@endsection
