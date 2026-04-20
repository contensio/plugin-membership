@extends('contensio::admin.layout')
@section('title', 'Content Access Control')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('contensio-membership.tiers.index') }}"
       class="text-gray-400 hover:text-gray-600 transition-colors"><i class="bi bi-arrow-left text-lg"></i></a>
    <h1 class="text-xl font-semibold text-gray-900">Content Access Control</h1>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Currently restricted content --}}
    <div>
        <h2 class="text-sm font-semibold text-gray-700 mb-3">Restricted content</h2>
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            @if($restricted->isEmpty())
                <div class="px-6 py-10 text-center text-sm text-gray-400">
                    {{ __('contensio-membership::contensio-membership.admin.no_restricted') }}
                </div>
            @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-4 py-3 text-left font-medium text-gray-600">Content</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-600">Required</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($restricted as $row)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium text-gray-900 text-sm">{{ $row->title }}</div>
                                <div class="text-xs text-gray-400">{{ $row->type }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">{{ $row->required }}</code>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('contensio-membership.content-access.destroy', $row->id) }}"
                                      method="POST" onsubmit="return confirm('Remove restriction?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center px-2 py-1 text-xs text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition-colors">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($restricted->hasPages())
                    <div class="px-4 py-3 border-t border-gray-100">{{ $restricted->links() }}</div>
                @endif
            @endif
        </div>
    </div>

    {{-- Add restriction --}}
    <div>
        <h2 class="text-sm font-semibold text-gray-700 mb-3">Restrict content</h2>
        <div class="bg-white border border-gray-200 rounded-xl p-5 space-y-4">

            {{-- Search content --}}
            <form method="GET" action="{{ route('contensio-membership.content-access.index') }}" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="{{ __('contensio-membership::contensio-membership.content_access.search_content') }}"
                       class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                <button type="submit"
                        class="px-3 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50 transition-colors">
                    Search
                </button>
            </form>

            @if($searchResults->isNotEmpty())
            <form action="{{ route('contensio-membership.content-access.store') }}" method="POST" class="space-y-3">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select content</label>
                    <select name="content_id" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                        <option value="">Choose...</option>
                        @foreach($searchResults as $item)
                            <option value="{{ $item->id }}">{{ $item->title }} ({{ $item->type }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('contensio-membership::contensio-membership.content_access.required_tier') }}
                    </label>
                    <select name="required"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                        <option value="any">{{ __('contensio-membership::contensio-membership.content_access.any_paid') }}</option>
                        @foreach($tiers as $tier)
                            @if(! $tier->isFree())
                            <option value="{{ $tier->slug }}">{{ $tier->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('contensio-membership::contensio-membership.content_access.preview_paragraphs') }}
                    </label>
                    <input type="number" name="preview_paragraphs" min="0" max="20" value="3"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                    <p class="mt-1 text-xs text-gray-400">{{ __('contensio-membership::contensio-membership.content_access.preview_hint') }}</p>
                </div>

                <button type="submit"
                        class="w-full px-4 py-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
                    {{ __('contensio-membership::contensio-membership.content_access.add_restriction') }}
                </button>
            </form>
            @elseif(request('search'))
                <p class="text-sm text-gray-400">No unrestricted content found matching "{{ request('search') }}".</p>
            @else
                <p class="text-sm text-gray-400">Search for content above to add a restriction.</p>
            @endif

        </div>
    </div>

</div>
@endsection
