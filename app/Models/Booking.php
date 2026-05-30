<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';
    protected $primaryKey = 'id_bookings';

    protected $fillable = [
        'id_user',
        'id_package',
        'id_guide',
        'name',
        'email',
        'phone',
        'tour_date',
        'peserta',
        'total_price',
        'status',
    ];

    // Relasi ke User (Wisatawan yang memesan)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    // Relasi ke Package (Paket Wisata yang dipilih)
    public function package()
    {
        return $this->belongsTo(Package::class, 'id_package', 'id_packages');
    }

    public function guide() {
        return $this->belongsTo(User::class, 'id_guide');
    }

    public function payments() {
        return $this->hasMany(Payment::class, 'id_bookings', 'id_bookings');
    }
    public function pesertaTurs() {
        return $this->hasMany(PesertaTur::class, 'id_bookings', 'id_bookings');
    }
    public function services() {
    return $this->belongsToMany(Service::class, 'booking_service', 'id_bookings', 'id_service');
    }
}