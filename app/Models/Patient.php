<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Schedules;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'medical_insurance_number', 
        'date_of_birth', 
        'gender', 
        'address'
    ];

    // Relasi balik (Belongs To) ke tabel User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi One-to-Many ke tabel Appointments (Janji Temu)
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}