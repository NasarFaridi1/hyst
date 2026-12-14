@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto p-6 md:p-8 space-y-6">

    <div>
        <a href="{{ route('admin.campaigns.index') }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-gray-800 transition-colors mb-2">
            &larr; Back to Campaigns
        </a>
        <h1 class="text-xl font-bold text-gray-900">Add Restaurant Campaign</h1>
        <p class="text-xs text-gray-500 mt-0.5">Create a campaign on behalf of a restaurant</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs space-y-1">
            <div class="font-bold">Please correct the errors below:</div>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 md:p-8">
        <form method="POST" action="{{ route('admin.campaigns.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Restaurant <span class="text-red-500">*</span>
                </label>
                <select name="restaurant_id"
                        required
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">Select Restaurant</option>
                    @foreach($restaurants as $restaurant)
                        <option value="{{ $restaurant->id }}" {{ old('restaurant_id') == $restaurant->id ? 'selected' : '' }}>
                            {{ $restaurant->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Title <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       required
                       placeholder="Campaign Title"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Tagline (Text)
                </label>
                <input type="text"
                       name="tagline"
                       value="{{ old('tagline') }}"
                       placeholder="Campaign Tagline"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Motive
                </label>
                <input type="text"
                       name="motive"
                       value="{{ old('motive') }}"
                       placeholder="Campaign Motive"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Description
                </label>
                <textarea name="description"
                          rows="4"
                          placeholder="Campaign description..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Campaign Image
                </label>
                <input type="file"
                       name="image"
                       accept="image/*"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm bg-gray-50">
                <p class="text-[11px] text-gray-400 mt-1">Allowed: JPG, PNG, GIF, WEBP (Max 4 MB)</p>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Status
                </label>
                <select name="status"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="pt-3 flex items-center justify-end gap-3">
                <a href="{{ route('admin.campaigns.index') }}"
                   class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold transition">
                    Cancel
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition">
                    Save Campaign
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
