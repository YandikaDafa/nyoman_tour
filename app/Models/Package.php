<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_packages';

    protected $fillable = [
        'title',
        'price',
        'duration',
        'img', 
        'destinations',
        'description'
    ];

    public function itineraries() {
    return $this->hasMany(Itinerary::class, 'id_packages', 'id_packages');
    }
}