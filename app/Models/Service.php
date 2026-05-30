<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';
    protected $primaryKey = 'id_services';
    protected $fillable = ['service_name', 'price', 'description'];

    /**
     * Relasi balik ke Booking (Many-to-Many)
     */
    public function bookings()
    {
        return $this->belongsToMany(
            Booking::class, 
            'booking_service', // Nama tabel pivot
            'id_service',      // Foreign key model ini di pivot
            'id_bookings'       // Foreign key model tujuan di pivot
        );
    }
}