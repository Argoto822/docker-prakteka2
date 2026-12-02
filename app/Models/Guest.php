<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    
    protected $fillable = ['full_name', 'phone', 'email', 'birth_date']; 
 
    public function bookings() 
    { 
        return $this->hasMany(Booking::class); 
    } 
} 

