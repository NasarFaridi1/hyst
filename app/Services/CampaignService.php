<?php

namespace App\Services;

use App\Mail\CampaignNotificationMail;
use App\Models\RestaurantCampaign;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CampaignService
{
    /**
     * Store a campaign image in public/restaurant_campaigns and optionally remove the previous one.
     */
    public function uploadImage(UploadedFile $file, ?string $previousPath = null): string
    {
        $directory = public_path('restaurant_campaigns');
        File::ensureDirectoryExists($directory);

        if ($previousPath) {
            $this->deleteImage($previousPath);
        }

        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return 'restaurant_campaigns/' . $filename;
    }

    /**
     * Delete a stored campaign image if it exists.
     */
    public function deleteImage(?string $path): void
    {
        if (!$path) {
            return;
        }

        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            @unlink($fullPath);
        }
    }

    /**
     * Send campaign creation notification emails to both Admin and Restaurant.
     */
    public function sendCreatedNotifications(RestaurantCampaign $campaign, ?string $fallbackRestaurantEmail = null): void
    {
        $campaign->loadMissing('restaurant');

        // 1. Admin recipients: all super_admin users + configured fallback admin addresses
        $superAdminEmails = User::where('role', 'super_admin')
            ->get()
            ->pluck('email')
            ->all();

        $adminRecipients = collect(array_merge($superAdminEmails, [
            'infoharry99@gmail.com',
            'nasar@thenexteck.com',
        ]))
            ->map(fn ($email) => is_string($email) ? trim($email) : '')
            ->filter(fn ($email) => $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL))
            ->unique()
            ->values()
            ->all();

        if (!empty($adminRecipients)) {
            try {
                Mail::to($adminRecipients)->send(new CampaignNotificationMail($campaign, 'admin'));
            } catch (\Throwable $e) {
                Log::error('Campaign Admin Notification Mail Error: ' . $e->getMessage(), [
                    'campaign_id' => $campaign->id,
                ]);
            }
        }

        // 2. Restaurant recipients: restaurant email and/or creating restaurant_admin user email
        $restaurantRecipients = collect([
            $campaign->restaurant->email ?? null,
            $fallbackRestaurantEmail,
        ])
            ->map(fn ($email) => is_string($email) ? trim($email) : '')
            ->filter(fn ($email) => $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL))
            ->unique()
            ->values()
            ->all();

        if (!empty($restaurantRecipients)) {
            try {
                Mail::to($restaurantRecipients)->send(new CampaignNotificationMail($campaign, 'restaurant'));
            } catch (\Throwable $e) {
                Log::error('Campaign Restaurant Notification Mail Error: ' . $e->getMessage(), [
                    'campaign_id' => $campaign->id,
                ]);
            }
        }
    }
}
