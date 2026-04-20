{{-- Settings hub card for Membership plugin --}}
<div class="bg-white border border-gray-200 rounded-xl p-5">
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-people text-gray-400"></i>
            Membership
        </h3>
        <a href="{{ route('contensio-membership.settings.index') }}"
           class="text-xs text-ember-500 hover:text-ember-600">Settings</a>
    </div>
    <div class="grid grid-cols-2 gap-3 mb-3 text-sm">
        <div>
            <div class="text-xl font-bold text-gray-900">{{ $membershipStats['active'] ?? 0 }}</div>
            <div class="text-xs text-gray-500">Active members</div>
        </div>
        <div>
            <div class="text-xl font-bold text-gray-900">{{ $membershipStats['tiers'] ?? 0 }}</div>
            <div class="text-xs text-gray-500">Plans</div>
        </div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('contensio-membership.members.index') }}"
           class="flex-1 px-3 py-1.5 text-xs text-center border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition-colors">
            Members
        </a>
        <a href="{{ route('contensio-membership.tiers.index') }}"
           class="flex-1 px-3 py-1.5 text-xs text-center border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition-colors">
            Plans
        </a>
    </div>
</div>
