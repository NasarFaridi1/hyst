<?php

namespace App\Http\Controllers\RestaurantAdmin;

use App\Http\Controllers\Controller;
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
     * Display a listing of the restaurant's campaigns.
     */
    public function index(Request $request)
    {
        $restaurantId = Auth::user()->restaurant_id;
        abort_if(!$restaurantId, 403, 'No restaurant associated with your account.');

        $query = RestaurantCampaign::where('restaurant_id', $restaurantId);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('tagline', 'like', "%{$search}%")
                  ->orWhere('motive', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $campaigns = $query->latest()->paginate(10)->withQueryString();

        return view('restaurant.campaigns.index', compact('campaigns'));
    }

    /**
     * Show the form for creating a new campaign.
     */
    public function create()
    {
        abort_if(!Auth::user()->restaurant_id, 403, 'No restaurant associated with your account.');

        return view('restaurant.campaigns.create');
    }

    /**
     * Store a newly created campaign and email both Admin and Restaurant.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        abort_if(!$user->restaurant_id, 403, 'No restaurant associated with your account.');

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'tagline'     => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'motive'      => 'nullable|string|max:255',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'status'      => 'nullable|in:active,inactive',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->campaignService->uploadImage($request->file('image'));
        }

        $campaign = RestaurantCampaign::create([
            'restaurant_id' => $user->restaurant_id,
            'user_id'       => $user->id,
            'title'         => trim($validated['title']),
            'tagline'       => isset($validated['tagline']) ? trim($validated['tagline']) : null,
            'description'   => $validated['description'] ?? null,
            'motive'        => isset($validated['motive']) ? trim($validated['motive']) : null,
            'image'         => $imagePath,
            'status'        => $validated['status'] ?? 'active',
        ]);

        $this->campaignService->sendCreatedNotifications($campaign, $user->email);

        return redirect()
            ->route('restaurant.campaigns.index')
            ->with('success', 'Campaign created successfully and notification emails sent.');
    }

    /**
     * Display the specified campaign.
     */
    public function show($id)
    {
        $restaurantId = Auth::user()->restaurant_id;
        abort_if(!$restaurantId, 403, 'No restaurant associated with your account.');

        $campaign = RestaurantCampaign::with('restaurant')
            ->where('restaurant_id', $restaurantId)
            ->findOrFail($id);

        return view('restaurant.campaigns.show', compact('campaign'));
    }

    /**
     * Show the form for editing the specified campaign.
     */
    public function edit($id)
    {
        $restaurantId = Auth::user()->restaurant_id;
        abort_if(!$restaurantId, 403, 'No restaurant associated with your account.');

        $campaign = RestaurantCampaign::where('restaurant_id', $restaurantId)->findOrFail($id);

        return view('restaurant.campaigns.edit', compact('campaign'));
    }

    /**
     * Update the specified campaign in storage.
     */
    public function update(Request $request, $id)
    {
        $restaurantId = Auth::user()->restaurant_id;
        abort_if(!$restaurantId, 403, 'No restaurant associated with your account.');

        $campaign = RestaurantCampaign::where('restaurant_id', $restaurantId)->findOrFail($id);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'tagline'     => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'motive'      => 'nullable|string|max:255',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'status'      => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('image')) {
            $campaign->image = $this->campaignService->uploadImage($request->file('image'), $campaign->image);
        }

        $campaign->title = trim($validated['title']);
        $campaign->tagline = isset($validated['tagline']) ? trim($validated['tagline']) : null;
        $campaign->description = $validated['description'] ?? null;
        $campaign->motive = isset($validated['motive']) ? trim($validated['motive']) : null;
        $campaign->status = $validated['status'];
        $campaign->save();

        return redirect()
            ->route('restaurant.campaigns.index')
            ->with('success', 'Campaign updated successfully.');
    }

    /**
     * Remove the specified campaign from storage.
     */
    public function destroy($id)
    {
        $restaurantId = Auth::user()->restaurant_id;
        abort_if(!$restaurantId, 403, 'No restaurant associated with your account.');

        $campaign = RestaurantCampaign::where('restaurant_id', $restaurantId)->findOrFail($id);

        $this->campaignService->deleteImage($campaign->image);
        $campaign->delete();

        return redirect()
            ->route('restaurant.campaigns.index')
            ->with('success', 'Campaign deleted successfully.');
    }
}
