<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_email',
        'customer_phone',
        'user_id',
        'subtotal',
        'total',
        'discount',
        'booking_date',
        'booking_time',
    ];

    protected static function booted()
    {
        static::created(function ($booking) {
            $invoice = 'INV-' . date('Ymd') . '-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT);

            $booking->invoice_number = $invoice;
            $booking->save();
        });
    }

    protected $casts = [
        'booking_date' => 'date',
        'booking_time' => 'datetime:H:i'
    ];

    public function bookingItems(){
        return $this->hasMany(BookingItem::class);
    }

    public function invoice(){
        return $this->hasMany(Invoice::class);
    }
}
