<?php

namespace App\Mail;

use App\Models\RestaurantCampaign;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CampaignNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public RestaurantCampaign $campaign;
    public string $recipientType;

    /**
     * Create a new message instance.
     */
    public function __construct(RestaurantCampaign $campaign, string $recipientType = 'admin')
    {
        $this->campaign = $campaign->loadMissing('restaurant');
        $this->recipientType = $recipientType;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $restaurantName = $this->campaign->restaurant->name ?? 'Restaurant';
        $subject = $this->recipientType === 'admin'
            ? "New Campaign Created by {$restaurantName}: {$this->campaign->title} - HYST"
            : "Campaign Submitted: {$this->campaign->title} - HYST";

        return $this->subject($subject)
            ->view('emails.campaign-notification')
            ->with([
                'campaign' => $this->campaign,
                'recipientType' => $this->recipientType,
            ]);
    }
}
