<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesertaTur extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'peserta_tur';

    // Primary key tabel
    protected $primaryKey = 'id_peserta_tur';

    // Kolom yang boleh diisi (Fillable)
    protected $fillable = [
        'id_bookings',
        'nama_peserta',
        'usia',
        'jenis_kelamin'
    ];

    // Relasi balik ke Booking
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id', 'id_bookings');
    }
}