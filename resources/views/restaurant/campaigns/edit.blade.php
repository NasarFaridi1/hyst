@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto p-6 md:p-8 space-y-6">

    <div>
        <a href="{{ route('restaurant.campaigns.index') }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-gray-800 transition-colors mb-2">
            &larr; Back to Campaigns
        </a>
        <h1 class="text-xl font-bold text-gray-900">Edit Campaign</h1>
        <p class="text-xs text-gray-500 mt-0.5">Update campaign title, tagline, description, image, motive or status</p>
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
        <form method="POST" action="{{ route('restaurant.campaigns.update', $campaign->id) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Title <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="title"
                       value="{{ old('title', $campaign->title) }}"
                       required
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Tagline (Text)
                </label>
                <input type="text"
                       name="tagline"
                       value="{{ old('tagline', $campaign->tagline) }}"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Motive
                </label>
                <input type="text"
                       name="motive"
                       value="{{ old('motive', $campaign->motive) }}"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Description
                </label>
                <textarea name="description"
                          rows="4"
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">{{ old('description', $campaign->description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Campaign Image
                </label>

                @if($campaign->image && file_exists(public_path($campaign->image)))
                    <div class="mb-3 w-full max-h-56 rounded-xl overflow-hidden border border-gray-200">
                        <img id="editCampaignPreviewImg" src="{{ asset($campaign->image) }}" alt="{{ $campaign->title }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <div id="editCampaignPreviewWrap" class="hidden mb-3 w-full max-h-56 rounded-xl overflow-hidden border border-gray-200">
                        <img id="editCampaignPreviewImg" src="#" alt="Preview" class="w-full h-full object-cover">
                    </div>
                @endif

                <input type="file"
                       name="image"
                       accept="image/*"
                       onchange="previewEditCampaignImage(this)"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm bg-gray-50">
                <p class="text-[11px] text-gray-400 mt-1">Leave blank to keep existing image (Max 4 MB)</p>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Status
                </label>
                <select name="status"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                    <option value="active" {{ old('status', $campaign->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $campaign->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="pt-3 flex items-center justify-end gap-3">
                <a href="{{ route('restaurant.campaigns.index') }}"
                   class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold transition">
                    Cancel
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-orange-500 to-amber-600 hover:from-orange-600 hover:to-amber-700 text-white text-sm font-semibold shadow-md transition">
                    Update Campaign
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewEditCampaignImage(input) {
    const file = input.files && input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (e) {
        const img = document.getElementById('editCampaignPreviewImg');
        img.src = e.target.result;
        const wrap = document.getElementById('editCampaignPreviewWrap');
        if (wrap) wrap.classList.remove('hidden');
    };
    reader.readAsDataURL(file);
}
</script>

@endsection
