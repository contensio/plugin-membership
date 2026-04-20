@extends('contensio::admin.layout')
@section('title', __('contensio-membership::contensio-membership.admin.tiers'))

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-semibold text-gray-900">
        {{ __('contensio-membership::contensio-membership.admin.tiers') }}
    </h1>
    <div class="flex items-center gap-2">
        <a href="{{ route('contensio-membership.content-access.index') }}"
           class="inline-flex items-center gap-2 px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
            <i class="bi bi-lock"></i> Content Access
        </a>
        <a href="{{ route('contensio-membership.settings.index') }}"
           class="inline-flex items-center gap-2 px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
            <i class="bi bi-gear"></i> Settings
        </a>
        <a href="{{ route('contensio-membership.tiers.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
            <i class="bi bi-plus-lg"></i>
            {{ __('contensio-membership::contensio-membership.admin.add_tier') }}
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    @if($tiers->isEmpty())
        <div class="px-6 py-16 text-center text-gray-400">
            <i class="bi bi-star text-4xl block mb-3"></i>
            {{ __('contensio-membership::contensio-membership.admin.no_tiers') }}
        </div>
    @else
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Plan</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Price</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Interval</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Members</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Featured</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($tiers as $tier)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <div class="font-medium text-gray-900">{{ $tier->name }}</div>
                        <div class="text-gray-400 text-xs font-mono">{{ $tier->slug }}</div>
                    </td>
                    <td class="px-4 py-3 text-gray-700">
                        @if($tier->isFree())
                            <span class="text-green-600 font-medium">Free</span>
                        @else
                            ${{ number_format($tier->price_cents / 100, 2) }}
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ $tier->intervalLabel() }}</td>
                    <td class="px-4 py-3 text-gray-700">{{ $tier->activeMemberCount() }}</td>
                    <td class="px-4 py-3">
                        @if($tier->is_active)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-50 text-green-700 border border-green-200">Active</span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-50 text-gray-500 border border-gray-200">Inactive</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($tier->is_featured)
                            <i class="bi bi-star-fill text-amber-400"></i>
                        @else
                            <span class="text-gray-200"><i class="bi bi-star"></i></span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="{{ route('contensio-membership.tiers.edit', $tier->id) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('contensio-membership.tiers.destroy', $tier->id) }}"
                              method="POST" class="inline"
                              onsubmit="return confirm('Delete this plan? Active members will not be affected.')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition-colors ml-1">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

{{-- Quick link to pricing page --}}
<div class="mt-4 text-sm text-gray-400">
    Public pricing page:
    <a href="{{ route('contensio-membership.public.pricing') }}" target="_blank"
       class="text-ember-600 hover:underline">
        {{ route('contensio-membership.public.pricing') }}
    </a>
</div>
@endsection
