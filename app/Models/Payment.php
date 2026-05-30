<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';
    protected $primaryKey = 'id_payments'; // Sesuai kolom di database Anda

    protected $fillable = [
        'id_bookings',
        'jumlah',
        'bukti_bayar',
        'status',
        'tanggal_bayar',
    ];

    // Relasi balik ke Booking
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'id_bookings', 'id_bookings');
    }
}