@extends(config('contensio-membership.public_layout', 'contensio::public.layout'))
@section('title', __('contensio-membership::contensio-membership.cancel.title'))

@section('content')
<div style="max-width:480px;margin:0 auto;text-align:center;padding:3rem 1rem;">
    <div style="font-size:3rem;margin-bottom:1rem;">&#128532;</div>
    <h1 style="font-size:1.625rem;font-weight:800;color:#111827;margin:0 0 .75rem;">
        {{ __('contensio-membership::contensio-membership.cancel.title') }}
    </h1>
    <p style="color:#6b7280;font-size:1rem;margin:0 0 2rem;">
        {{ __('contensio-membership::contensio-membership.cancel.message') }}
    </p>
    <div style="display:flex;gap:.75rem;justify-content:center;flex-wrap:wrap;">
        <a href="{{ route('contensio-membership.public.pricing') }}"
           style="padding:.625rem 1.5rem;background:#f97316;color:#fff;border-radius:8px;font-size:.9375rem;font-weight:600;text-decoration:none;">
            {{ __('contensio-membership::contensio-membership.cancel.view_plans') }}
        </a>
        <a href="{{ url('/') }}"
           style="padding:.625rem 1.5rem;border:1px solid #e5e7eb;color:#374151;border-radius:8px;font-size:.9375rem;font-weight:500;text-decoration:none;">
            {{ __('contensio-membership::contensio-membership.cancel.go_home') }}
        </a>
    </div>
</div>
@endsection
