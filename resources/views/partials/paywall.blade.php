{{--
    Paywall overlay — injected after preview paragraphs by PaywallRenderer.
    Variables: $tiers (Collection<MembershipTier>), $required (string: 'any' or comma-separated slugs)
--}}
<div class="contensio-paywall my-8 relative">
    {{-- Gradient fade over the last bit of preview content --}}
    <div class="contensio-paywall__fade" aria-hidden="true"
         style="height:120px;margin-top:-120px;background:linear-gradient(to bottom,rgba(255,255,255,0),#fff);position:relative;z-index:1;pointer-events:none;"></div>

    <div class="contensio-paywall__box" style="border:1px solid #e5e7eb;border-radius:12px;padding:2rem;background:#fff;text-align:center;max-width:560px;margin:0 auto;">
        <div style="font-size:2rem;margin-bottom:.75rem;">&#128274;</div>
        <h3 style="font-size:1.25rem;font-weight:700;color:#111827;margin:0 0 .5rem;">
            {{ __('contensio-membership::contensio-membership.paywall.title') }}
        </h3>
        <p style="color:#6b7280;font-size:.9375rem;margin:0 0 1.5rem;">
            {{ __('contensio-membership::contensio-membership.paywall.subtitle') }}
        </p>

        @if($tiers->isNotEmpty())
        <div style="display:flex;flex-wrap:wrap;gap:.75rem;justify-content:center;margin-bottom:1.5rem;">
            @foreach($tiers as $tier)
            <div style="border:1px solid {{ $tier->is_featured ? '#f97316' : '#e5e7eb' }};border-radius:10px;padding:1rem 1.25rem;text-align:center;min-width:140px;background:{{ $tier->is_featured ? '#fff7ed' : '#f9fafb' }};">
                <div style="font-weight:600;color:#111827;font-size:.9375rem;">{{ $tier->name }}</div>
                <div style="color:#f97316;font-weight:700;font-size:1.125rem;margin:.25rem 0;">
                    {{ $tier->formattedPrice() }}
                    @if($tier->interval === 'month')
                        <span style="font-size:.75rem;font-weight:400;color:#9ca3af;">/mo</span>
                    @elseif($tier->interval === 'year')
                        <span style="font-size:.75rem;font-weight:400;color:#9ca3af;">/yr</span>
                    @endif
                </div>
                @if($tier->features && count($tier->features))
                <ul style="list-style:none;padding:0;margin:.5rem 0 0;font-size:.8125rem;color:#6b7280;text-align:left;">
                    @foreach(array_slice($tier->features, 0, 3) as $feature)
                    <li style="padding:.125rem 0;">&#10003; {{ $feature }}</li>
                    @endforeach
                </ul>
                @endif
                <a href="{{ route('contensio-membership.public.pricing') }}#tier-{{ $tier->slug }}"
                   style="display:block;margin-top:.75rem;padding:.4375rem .875rem;background:#f97316;color:#fff;border-radius:6px;font-size:.8125rem;font-weight:600;text-decoration:none;">
                    {{ __('contensio-membership::contensio-membership.paywall.get_plan', ['name' => $tier->name]) }}
                </a>
            </div>
            @endforeach
        </div>
        @endif

        <p style="font-size:.8125rem;color:#9ca3af;">
            {{ __('contensio-membership::contensio-membership.paywall.already_member') }}
            <a href="{{ route('contensio-membership.public.account') }}"
               style="color:#f97316;text-decoration:underline;">
                {{ __('contensio-membership::contensio-membership.paywall.sign_in') }}
            </a>
        </p>
    </div>
</div>
