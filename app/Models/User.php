<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Memastikan role admin atau guide bisa disimpan
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relasi ke model Booking.
     * Seorang user (guide) bisa memiliki banyak pesanan yang ditugaskan kepadanya.
     */
    public function bookings()
    {
        // Menghubungkan user_id/id dengan guide_id di tabel bookings
        return $this->hasMany(Booking::class, 'id_guide', 'id');
    }

    /**
     * Helper untuk mengecek role (opsional tapi sangat berguna).
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isGuide()
    {
        return $this->role === 'guide';
    }
}