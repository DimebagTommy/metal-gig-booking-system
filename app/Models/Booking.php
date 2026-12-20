<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'gig_id',
        'customer_name',
        'email',
        'quantity'
    ];

    public function gig()
    {
        return $this->belongsTo(Gig::class);
    }
}