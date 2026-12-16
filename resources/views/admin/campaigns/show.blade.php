@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto p-6 md:p-8 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.campaigns.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-gray-800 transition-colors mb-2">
                &larr; Back to Campaigns
            </a>
            <h1 class="text-2xl font-bold text-gray-900">{{ $campaign->title }}</h1>
            @if($campaign->tagline)
                <p class="text-sm text-orange-600 font-medium mt-1">{{ $campaign->tagline }}</p>
            @endif
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.campaigns.edit', $campaign->id) }}"
               class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                Edit Campaign
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if($campaign->image && file_exists(public_path($campaign->image)))
            <div class="w-full max-h-96 overflow-hidden bg-gray-100 border-b border-gray-100">
                <img src="{{ asset($campaign->image) }}" alt="{{ $campaign->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="p-6 md:p-8 space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-gray-50 rounded-xl p-4">
                    <div class="text-xs font-semibold text-gray-500 uppercase">Restaurant</div>
                    <div class="mt-1 text-sm font-bold text-gray-900">{{ $campaign->restaurant->name ?? 'N/A' }}</div>
                    <div class="text-xs text-gray-500">{{ $campaign->restaurant->email ?? '' }}</div>
                </div>

                <div class="bg-gray-50 rounded-xl p-4">
                    <div class="text-xs font-semibold text-gray-500 uppercase">Status</div>
                    <div class="mt-1">
                        @if($campaign->status === 'active')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Active
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 border border-gray-200">
                                Inactive
                            </span>
                        @endif
                    </div>
                </div>

                <div class="bg-gray-50 rounded-xl p-4">
                    <div class="text-xs font-semibold text-gray-500 uppercase">Motive</div>
                    <div class="mt-1 text-sm font-semibold text-gray-900">{{ $campaign->motive ?: '—' }}</div>
                </div>

                <div class="bg-gray-50 rounded-xl p-4">
                    <div class="text-xs font-semibold text-gray-500 uppercase">Created At</div>
                    <div class="mt-1 text-sm font-semibold text-gray-900">
                        {{ $campaign->created_at ? $campaign->created_at->format('d M Y, h:i A') : '—' }}
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Description</h2>
                <div class="bg-gray-50 rounded-xl p-4 text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                    {{ $campaign->description ?: 'No description provided.' }}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
