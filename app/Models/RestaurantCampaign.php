<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantCampaign extends Model
{
    use HasFactory;

    protected $table = 'restaurant_campaigns';

    protected $fillable = [
        'restaurant_id',
        'user_id',
        'title',
        'tagline',
        'description',
        'image',
        'motive',
        'status',
    ];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
