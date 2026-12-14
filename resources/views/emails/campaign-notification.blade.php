<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Campaign Notification - HYST</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f7f7f5; color: #333333; margin: 0; padding: 24px; }
        .container { max-width: 620px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 14px; box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06); }
        .header { text-align: center; border-bottom: 2px solid #F0F0EC; padding-bottom: 18px; margin-bottom: 22px; }
        .header h2 { color: #C25A2A; margin: 0; font-size: 22px; }
        .badge { display: inline-block; background: #C25A2A; color: #ffffff; padding: 5px 14px; border-radius: 20px; font-weight: 600; font-size: 12px; margin-top: 10px; }
        .banner-img { width: 100%; max-height: 260px; object-fit: cover; border-radius: 10px; margin: 16px 0; border: 1px solid #eee; }
        .details-table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        .details-table th, .details-table td { text-align: left; padding: 11px 14px; border-bottom: 1px solid #eeeeee; vertical-align: top; font-size: 14px; }
        .details-table th { background-color: #fafafa; color: #666666; font-weight: 600; width: 32%; }
        .cta-wrap { text-align: center; margin-top: 24px; }
        .cta-btn { display: inline-block; background: #C25A2A; color: #ffffff !important; text-decoration: none; padding: 11px 22px; border-radius: 8px; font-weight: 600; font-size: 14px; }
        .footer { margin-top: 28px; text-align: center; font-size: 12px; color: #888888; border-top: 1px solid #eeeeee; padding-top: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>HYST - Restaurant Campaign</h2>
            <div class="badge">
                {{ $recipientType === 'admin' ? 'Admin Alert: New Campaign' : 'Campaign Confirmation' }}
            </div>
        </div>

        @if($recipientType === 'admin')
            <p>A new campaign has been created by <strong>{{ $campaign->restaurant->name ?? 'a restaurant' }}</strong>. Here are the campaign details:</p>
        @else
            <p>Hello <strong>{{ $campaign->restaurant->name ?? 'Partner' }}</strong>,</p>
            <p>Your new campaign has been created successfully on HYST. Below is a summary of your submission:</p>
        @endif

        @if(!empty($campaign->image))
            <img src="{{ asset($campaign->image) }}" alt="{{ $campaign->title }}" class="banner-img">
        @endif

        <table class="details-table">
            <tr>
                <th>Restaurant</th>
                <td><strong>{{ $campaign->restaurant->name ?? 'N/A' }}</strong></td>
            </tr>
            <tr>
                <th>Title</th>
                <td><strong>{{ $campaign->title }}</strong></td>
            </tr>
            <tr>
                <th>Tagline</th>
                <td>{{ $campaign->tagline ?: 'N/A' }}</td>
            </tr>
            <tr>
                <th>Motive</th>
                <td>{{ $campaign->motive ?: 'N/A' }}</td>
            </tr>
            <tr>
                <th>Description</th>
                <td>{!! nl2br(e($campaign->description ?: 'N/A')) !!}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ ucfirst($campaign->status ?? 'active') }}</td>
            </tr>
            <tr>
                <th>Created At</th>
                <td>{{ optional($campaign->created_at)->format('F j, Y, g:i a') }}</td>
            </tr>
        </table>

        <div class="cta-wrap">
            @if($recipientType === 'admin')
                <a href="{{ route('admin.campaigns.show', $campaign->id) }}" class="cta-btn">View Campaign in Admin Panel</a>
            @else
                <a href="{{ route('restaurant.campaigns.show', $campaign->id) }}" class="cta-btn">View Campaign in Restaurant Panel</a>
            @endif
        </div>

        <div class="footer">
            <p>This is an automated notification from the HYST platform.</p>
        </div>
    </div>
</body>
</html>
