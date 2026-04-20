@extends(config('contensio-membership.public_layout', 'contensio::public.layout'))
@section('title', $title ?? 'Membership Plans')

@section('content')
<div class="contensio-pricing">

    <div style="text-align:center;margin-bottom:3rem;">
        <h1 style="font-size:2rem;font-weight:800;color:#111827;margin:0 0 .75rem;">
            {{ $title ?? __('contensio-membership::contensio-membership.pricing.title') }}
        </h1>
        <p style="color:#6b7280;font-size:1.0625rem;max-width:520px;margin:0 auto;">
            {{ __('contensio-membership::contensio-membership.pricing.subtitle') }}
        </p>
    </div>

    @if(session('error'))
        <div style="max-width:600px;margin:0 auto 1.5rem;padding:.875rem 1.25rem;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;border-radius:8px;font-size:.9375rem;">
            {{ session('error') }}
        </div>
    @endif

    <div style="display:flex;flex-wrap:wrap;gap:1.5rem;justify-content:center;align-items:flex-start;">
        @foreach($tiers as $tier)
        <div id="tier-{{ $tier->slug }}"
             style="border:2px solid {{ $tier->is_featured ? '#f97316' : '#e5e7eb' }};border-radius:14px;padding:2rem;background:#fff;width:280px;max-width:100%;position:relative;{{ $tier->is_featured ? 'box-shadow:0 4px 24px rgba(249,115,22,.15);' : '' }}">

            @if($tier->is_featured)
            <div style="position:absolute;top:-12px;left:50%;transform:translateX(-50%);background:#f97316;color:#fff;font-size:.6875rem;font-weight:700;padding:.25rem .875rem;border-radius:99px;white-space:nowrap;letter-spacing:.04em;">
                {{ __('contensio-membership::contensio-membership.pricing.popular') }}
            </div>
            @endif

            <h2 style="font-size:1.125rem;font-weight:700;color:#111827;margin:0 0 .5rem;">{{ $tier->name }}</h2>

            @if($tier->description)
            <p style="font-size:.875rem;color:#6b7280;margin:0 0 1rem;">{{ $tier->description }}</p>
            @endif

            <div style="margin-bottom:1.5rem;">
                @if($tier->isFree())
                    <span style="font-size:2rem;font-weight:800;color:#111827;">Free</span>
                @else
                    <span style="font-size:2rem;font-weight:800;color:#111827;">{{ $tier->formattedPrice() }}</span>
                    @if($tier->interval === 'month')
                        <span style="font-size:.875rem;color:#9ca3af;"> /month</span>
                    @elseif($tier->interval === 'year')
                        <span style="font-size:.875rem;color:#9ca3af;"> /year</span>
                    @elseif($tier->interval === 'lifetime')
                        <span style="font-size:.875rem;color:#9ca3af;"> one-time</span>
                    @endif
                @endif
            </div>

            @if($tier->features && count($tier->features))
            <ul style="list-style:none;padding:0;margin:0 0 1.5rem;font-size:.875rem;color:#374151;">
                @foreach($tier->features as $feature)
                <li style="display:flex;align-items:flex-start;gap:.5rem;padding:.3125rem 0;">
                    <span style="color:#22c55e;font-weight:700;flex-shrink:0;">&#10003;</span>
                    <span>{{ $feature }}</span>
                </li>
                @endforeach
            </ul>
            @endif

            @if($currentMembership && $currentMembership->tier_id === $tier->id)
                <div style="display:block;width:100%;text-align:center;padding:.6875rem 1rem;background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;border-radius:8px;font-size:.9375rem;font-weight:600;">
                    {{ __('contensio-membership::contensio-membership.pricing.current_plan') }}
                </div>
            @else
                <form action="{{ route('contensio-membership.public.subscribe') }}" method="POST">
                    @csrf
                    <input type="hidden" name="tier" value="{{ $tier->slug }}">
                    <button type="submit"
                            style="display:block;width:100%;padding:.6875rem 1rem;background:{{ $tier->is_featured ? '#f97316' : '#111827' }};color:#fff;border:none;border-radius:8px;font-size:.9375rem;font-weight:600;cursor:pointer;">
                        @if($tier->isFree())
                            {{ __('contensio-membership::contensio-membership.pricing.get_free') }}
                        @else
                            {{ __('contensio-membership::contensio-membership.pricing.get_started') }}
                        @endif
                    </button>
                </form>
            @endif
        </div>
        @endforeach
    </div>

    @if($tiers->isEmpty())
    <div style="text-align:center;padding:4rem 1rem;color:#9ca3af;">
        {{ __('contensio-membership::contensio-membership.pricing.no_plans') }}
    </div>
    @endif

</div>
@endsection
