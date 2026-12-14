<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\RestaurantCampaign;
use App\Services\CampaignService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CampaignController extends Controller
{
    public function __construct(protected CampaignService $campaignService)
    {
    }

    /**
     * Display a listing of all restaurant campaigns.
     */
    public function index(Request $request)
    {
        $query = RestaurantCampaign::with('restaurant');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('tagline', 'like', "%{$search}%")
                  ->orWhere('motive', 'like', "%{$search}%");
            });
        }

        if ($request->filled('restaurant_id')) {
            $query->where('restaurant_id', $request->restaurant_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $campaigns = $query->latest()->paginate(15)->withQueryString();
        $restaurants = Restaurant::orderBy('name')->get(['id', 'name']);

        return view('admin.campaigns.index', compact('campaigns', 'restaurants'));
    }

    /**
     * Show the form for creating a new campaign.
     */
    public function create()
    {
        $restaurants = Restaurant::orderBy('name')->get(['id', 'name']);

        return view('admin.campaigns.create', compact('restaurants'));
    }

    /**
     * Store a newly created campaign from Admin panel.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'title'         => 'required|string|max:255',
            'tagline'       => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'motive'        => 'nullable|string|max:255',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'status'        => 'required|in:active,inactive',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->campaignService->uploadImage($request->file('image'));
        }

        RestaurantCampaign::create([
            'restaurant_id' => $validated['restaurant_id'],
            'user_id'       => Auth::id(),
            'title'         => trim($validated['title']),
            'tagline'       => isset($validated['tagline']) ? trim($validated['tagline']) : null,
            'description'   => $validated['description'] ?? null,
            'motive'        => isset($validated['motive']) ? trim($validated['motive']) : null,
            'image'         => $imagePath,
            'status'        => $validated['status'],
        ]);

        return redirect()
            ->route('admin.campaigns.index')
            ->with('success', 'Campaign created successfully.');
    }

    /**
     * Display the specified campaign.
     */
    public function show($id)
    {
        $campaign = RestaurantCampaign::with(['restaurant', 'user'])->findOrFail($id);

        return view('admin.campaigns.show', compact('campaign'));
    }

    /**
     * Show the form for editing the specified campaign.
     */
    public function edit($id)
    {
        $campaign = RestaurantCampaign::findOrFail($id);
        $restaurants = Restaurant::orderBy('name')->get(['id', 'name']);

        return view('admin.campaigns.edit', compact('campaign', 'restaurants'));
    }

    /**
     * Update the specified campaign in storage.
     */
    public function update(Request $request, $id)
    {
        $campaign = RestaurantCampaign::findOrFail($id);

        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'title'         => 'required|string|max:255',
            'tagline'       => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'motive'        => 'nullable|string|max:255',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'status'        => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('image')) {
            $campaign->image = $this->campaignService->uploadImage($request->file('image'), $campaign->image);
        }

        $campaign->restaurant_id = $validated['restaurant_id'];
        $campaign->title = trim($validated['title']);
        $campaign->tagline = isset($validated['tagline']) ? trim($validated['tagline']) : null;
        $campaign->description = $validated['description'] ?? null;
        $campaign->motive = isset($validated['motive']) ? trim($validated['motive']) : null;
        $campaign->status = $validated['status'];
        $campaign->save();

        return redirect()
            ->route('admin.campaigns.index')
            ->with('success', 'Campaign updated successfully.');
    }

    /**
     * Remove the specified campaign from storage.
     */
    public function destroy($id)
    {
        $campaign = RestaurantCampaign::findOrFail($id);

        $this->campaignService->deleteImage($campaign->image);
        $campaign->delete();

        return redirect()
            ->route('admin.campaigns.index')
            ->with('success', 'Campaign deleted successfully.');
    }
}
