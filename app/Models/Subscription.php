<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'name',           
        'duration_days',  
        'price',
    ];


    
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_subscriptions')
            ->withPivot('starts_at', 'ends_at');
    }
}
