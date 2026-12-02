<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
     protected $fillable = [ 
        'room_id','guest_id','check_in','check_out','status','comment' 
    ]; 
 
    public function room() 
    { 
        return $this->belongsTo(Room::class); 
    } 
 
    public function guest() 
    { 
        return $this->belongsTo(Guest::class); 
    } 
 
    public function services() 
    { 
        return $this->belongsToMany(Service::class) 
            ->withPivot(['qty', 'price_at_time']) 
            ->withTimestamps(); 
    }
}
