<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gig extends Model
{
    use HasFactory;

    protected $fillable = [
        'venue_id',
        'name',
        'bands',
        'genre',
        'starts_at',
        'ticket_price'
    ];

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getTicketsLeftAttribute()
    {
        return $this->venue->capacity - $this->bookings->sum('quantity');
    }
}