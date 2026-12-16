@extends('layouts.app')

@section('content')

<div class="p-6 md:p-8 max-w-7xl mx-auto space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center font-bold">
                <i data-lucide="rocket" class="w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold text-gray-900">Campaigns</h1>
                <p class="text-xs text-gray-500 mt-0.5">Create, edit and manage your restaurant promotional campaigns</p>
            </div>
        </div>

        <a href="{{ route('restaurant.campaigns.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-orange-500 to-amber-600 hover:from-orange-600 hover:to-amber-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-md shadow-orange-500/20 transition-all duration-200 hover:shadow-lg">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Add New Campaign
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between shadow-sm">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">&times;</button>
        </div>
    @endif

    {{-- Filter Bar --}}
    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
        <form method="GET" action="{{ route('restaurant.campaigns.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search title, tagline or motive..."
                   class="md:col-span-2 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">

            <select name="status"
                    class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                <option value="">All Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 bg-gray-900 hover:bg-black text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition">
                    Filter
                </button>
                <a href="{{ route('restaurant.campaigns.index') }}"
                   class="px-4 py-2.5 rounded-xl text-sm font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Campaigns Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if($campaigns->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[750px]">
                    <thead>
                        <tr class="bg-gray-50/70 border-b border-gray-100 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            <th class="px-6 py-4">Image</th>
                            <th class="px-6 py-4">Title &amp; Tagline</th>
                            <th class="px-6 py-4">Motive</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Created</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach($campaigns as $campaign)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="w-24 h-16 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 flex-shrink-0">
                                        @if($campaign->image && file_exists(public_path($campaign->image)))
                                            <img src="{{ asset($campaign->image) }}" alt="{{ $campaign->title }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-[11px]">No Image</div>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ $campaign->title }}</div>
                                    @if($campaign->tagline)
                                        <div class="text-xs text-orange-600 font-medium mt-0.5">{{ $campaign->tagline }}</div>
                                    @endif
                                    @if($campaign->description)
                                        <div class="text-xs text-gray-500 mt-1 line-clamp-2 max-w-xs">
                                            {{ \Illuminate\Support\Str::limit($campaign->description, 90) }}
                                        </div>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-gray-700">
                                    {{ $campaign->motive ?: '—' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($campaign->status === 'active')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 border border-gray-200">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-xs text-gray-500">
                                    {{ $campaign->created_at ? $campaign->created_at->format('d M Y') : '' }}
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('restaurant.campaigns.show', $campaign->id) }}"
                                           class="px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold transition">
                                            View
                                        </a>
                                        <a href="{{ route('restaurant.campaigns.edit', $campaign->id) }}"
                                           class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold transition">
                                            Edit
                                        </a>
                                        <form method="POST"
                                              action="{{ route('restaurant.campaigns.destroy', $campaign->id) }}"
                                              onsubmit="return confirm('Are you sure you want to delete this campaign?');"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold transition">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-100">
                {{ $campaigns->links() }}
            </div>
        @else
            <div class="p-12 text-center space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center mx-auto">
                    <i data-lucide="rocket" class="w-6 h-6"></i>
                </div>
                <h3 class="text-base font-bold text-gray-900">No Campaigns Found</h3>
                <p class="text-xs text-gray-500">Create your first campaign to promote offers, events, or new dishes.</p>
                <div class="pt-2">
                    <a href="{{ route('restaurant.campaigns.create') }}"
                       class="inline-flex items-center gap-2 bg-orange-600 hover:bg-orange-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition">
                        Add Campaign
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

@endsection
