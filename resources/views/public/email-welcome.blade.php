<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Welcome to {{ config('app.name') }}</title>
    <style>
        body { margin:0; padding:0; background:#f9fafb; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
        .wrap { max-width:560px; margin:2rem auto; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e5e7eb; }
        .header { background:#111827; padding:1.5rem 2rem; }
        .header h1 { color:#fff; margin:0; font-size:1.25rem; font-weight:700; }
        .body { padding:2rem; color:#374151; font-size:1rem; line-height:1.6; }
        .body h2 { font-size:1.375rem; font-weight:800; color:#111827; margin-top:0; }
        .plan-box { background:#f9fafb; border:1px solid #e5e7eb; border-radius:10px; padding:1.25rem 1.5rem; margin:1.5rem 0; }
        .plan-box .label { font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:#9ca3af; margin-bottom:.25rem; }
        .plan-box .value { font-size:1.125rem; font-weight:700; color:#111827; }
        .btn { display:inline-block; padding:.6875rem 1.5rem; background:#f97316; color:#fff; border-radius:8px; font-size:.9375rem; font-weight:600; text-decoration:none; }
        .footer { padding:1.25rem 2rem; border-top:1px solid #f3f4f6; font-size:.8125rem; color:#9ca3af; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="header">
        <h1>{{ config('app.name') }}</h1>
    </div>
    <div class="body">
        <h2>Welcome, {{ $membership->name }}! &#127881;</h2>
        <p>Your membership is now active. Here are your details:</p>

        <div class="plan-box">
            <div class="label">Plan</div>
            <div class="value">{{ $membership->tier?->name ?? 'Membership' }}</div>
            @if($membership->tier && !$membership->tier->isFree())
            <div style="margin-top:.5rem;font-size:.875rem;color:#6b7280;">
                {{ $membership->tier->intervalLabel() }}
                @if($membership->current_period_end)
                 &middot; Renews {{ $membership->current_period_end->format('M d, Y') }}
                @elseif($membership->tier->interval === 'lifetime')
                 &middot; Lifetime access
                @endif
            </div>
            @endif
        </div>

        <p>You now have full access to all member-only content. Enjoy!</p>

        <p>
            <a href="{{ route('contensio-membership.public.account') }}" class="btn">
                View My Account
            </a>
        </p>

        <p style="font-size:.875rem;color:#6b7280;margin-top:1.5rem;">
            Questions? Reply to this email and we'll be happy to help.
        </p>
    </div>
    <div class="footer">
        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </div>
</div>
</body>
</html>
