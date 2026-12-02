<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
     protected $fillable = ['title', 'price', 'is_active']; 
 
    public function bookings() 
    { 
        return $this->belongsToMany(Booking::class) 
            ->withPivot(['qty', 'price_at_time']) 
            ->withTimestamps(); 
    } 
} 


