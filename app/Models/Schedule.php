<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    // Mendaftarkan kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'doctor_id',
        'date',
        'start_time',
        'end_time',
        'max_patients'
    ];

    /**
     * Relasi Balik (Belongs To): Jadwal ini milik siapa? 
     * Jawab: Milik satu orang Dokter.
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Relasi One-to-Many: Satu jadwal bisa dibooking oleh banyak janji temu.
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}