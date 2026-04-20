@extends('contensio::admin.layout')
@section('title', __('contensio-membership::contensio-membership.admin.members'))

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-semibold text-gray-900">
        {{ __('contensio-membership::contensio-membership.admin.members') }}
    </h1>
    <a href="{{ route('contensio-membership.tiers.index') }}"
       class="inline-flex items-center gap-2 px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
        <i class="bi bi-star"></i> Plans
    </a>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    <div class="bg-white border border-gray-200 rounded-xl p-4">
        <div class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</div>
        <div class="text-sm text-gray-500 mt-0.5">Total members</div>
    </div>
    <div class="bg-white border border-gray-200 rounded-xl p-4">
        <div class="text-2xl font-bold text-green-600">{{ $stats['active'] }}</div>
        <div class="text-sm text-gray-500 mt-0.5">Active</div>
    </div>
    <div class="bg-white border border-gray-200 rounded-xl p-4">
        <div class="text-2xl font-bold text-gray-500">{{ $stats['canceled'] }}</div>
        <div class="text-sm text-gray-500 mt-0.5">Canceled</div>
    </div>
    <div class="bg-white border border-gray-200 rounded-xl p-4">
        <div class="text-2xl font-bold text-red-600">{{ $stats['past_due'] }}</div>
        <div class="text-sm text-gray-500 mt-0.5">Past due</div>
    </div>
</div>

{{-- Filters --}}
<form method="GET" class="flex gap-3 mb-4">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Search by name or email..."
           class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
    <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
        <option value="">All statuses</option>
        <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Active</option>
        <option value="trialing" {{ request('status') === 'trialing' ? 'selected' : '' }}>Trialing</option>
        <option value="canceled" {{ request('status') === 'canceled' ? 'selected' : '' }}>Canceled</option>
        <option value="past_due" {{ request('status') === 'past_due' ? 'selected' : '' }}>Past Due</option>
    </select>
    <button type="submit"
            class="px-4 py-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
        Filter
    </button>
    @if(request('search') || request('status'))
        <a href="{{ route('contensio-membership.members.index') }}"
           class="px-4 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50 transition-colors">Clear</a>
    @endif
</form>

<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    @if($members->isEmpty())
        <div class="px-6 py-16 text-center text-gray-400">
            <i class="bi bi-people text-4xl block mb-3"></i>
            {{ __('contensio-membership::contensio-membership.admin.no_members') }}
        </div>
    @else
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Member</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Plan</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Period ends</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Joined</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($members as $member)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <div class="font-medium text-gray-900">{{ $member->name }}</div>
                        <div class="text-gray-400 text-xs">{{ $member->email }}</div>
                    </td>
                    <td class="px-4 py-3 text-gray-700">{{ $member->tier?->name ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $member->statusBadgeClass() }}">
                            {{ ucfirst(str_replace('_', ' ', $member->status)) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-xs">
                        {{ $member->current_period_end?->format('M d, Y') ?? ($member->tier?->interval === 'lifetime' ? 'Lifetime' : '-') }}
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-xs">
                        {{ $member->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('contensio-membership.members.show', $member->id) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            View
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($members->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">{{ $members->links() }}</div>
        @endif
    @endif
</div>
@endsection
