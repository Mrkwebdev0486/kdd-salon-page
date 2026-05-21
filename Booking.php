<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';
    //
   protected $fillable = [
    'full_name',
    'phone',
    'email',
    'booking_date',
    'booking_time'
   ];
}
