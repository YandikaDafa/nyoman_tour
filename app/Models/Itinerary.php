<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Itinerary extends Model
{
    // Tentukan primary key sesuai ERD
    protected $primaryKey = 'id_itinerary';

    protected $fillable = [
        'id_packages', 
        'day_number', 
        'time', 
        'activity', 
        'description'
    ];

    // Relasi balik ke Package
    public function package()
    {
        return $this->belongsTo(Package::class, 'id_packages', 'id_packages');
    }
}