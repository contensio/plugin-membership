@extends(config('contensio-membership.public_layout', 'contensio::public.layout'))
@section('title', __('contensio-membership::contensio-membership.success.title'))

@section('content')
<div style="max-width:520px;margin:0 auto;text-align:center;padding:3rem 1rem;">
    <div style="font-size:3rem;margin-bottom:1rem;">&#127881;</div>
    <h1 style="font-size:1.625rem;font-weight:800;color:#111827;margin:0 0 .75rem;">
        {{ __('contensio-membership::contensio-membership.success.title') }}
    </h1>
    <p style="color:#6b7280;font-size:1rem;margin:0 0 2rem;">
        {{ __('contensio-membership::contensio-membership.success.message') }}
    </p>

    @if($membership)
    <div style="border:1px solid #e5e7eb;border-radius:12px;padding:1.5rem;background:#f9fafb;margin-bottom:2rem;text-align:left;">
        <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:.05em;color:#9ca3af;margin-bottom:.375rem;">Your plan</div>
        <div style="font-size:1.125rem;font-weight:700;color:#111827;">{{ $membership->tier?->name ?? 'Membership' }}</div>
        @if($membership->tier?->interval && $membership->tier->interval !== 'lifetime' && $membership->tier->interval !== 'free')
        <div style="font-size:.875rem;color:#6b7280;margin-top:.25rem;">{{ $membership->tier->intervalLabel() }}</div>
        @endif
    </div>
    @endif

    <div style="display:flex;gap:.75rem;justify-content:center;flex-wrap:wrap;">
        <a href="{{ route('contensio-membership.public.account') }}"
           style="padding:.625rem 1.5rem;background:#f97316;color:#fff;border-radius:8px;font-size:.9375rem;font-weight:600;text-decoration:none;">
            {{ __('contensio-membership::contensio-membership.success.my_account') }}
        </a>
        <a href="{{ url('/') }}"
           style="padding:.625rem 1.5rem;border:1px solid #e5e7eb;color:#374151;border-radius:8px;font-size:.9375rem;font-weight:500;text-decoration:none;">
            {{ __('contensio-membership::contensio-membership.success.go_home') }}
        </a>
    </div>
</div>
@endsection
