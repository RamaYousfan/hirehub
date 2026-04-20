<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'bio',
        'hourly_rate',
        'phone',
        'avatar',
        'availability',
        'portfolio_links',
    ];

    protected $casts = [
        'portfolio_links' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
