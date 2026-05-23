<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\schedules; 

class Doctor extends Model
{
    use HasFactory;

    // Kolom yang diizinkan untuk diisi data
    protected $fillable = [
        'user_id', 
        'specialization', 
        'license_number', 
        'biography'
    ];

    // Relasi balik (Belongs To) ke tabel User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi One-to-Many ke tabel Schedules (Jadwal)
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}