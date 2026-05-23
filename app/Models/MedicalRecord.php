<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'diagnosis',
        'treatment_plan',
        'prescription'
    ];

    /**
     * Relasi Balik (Belongs To): Rekam medis ini berasal dari janji temu mana?
     */
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    /**
     * Relasi Polymorphic (Morph Many): Satu rekam medis bisa memiliki banyak file lampiran
     * (misalnya: hasil rontgen, foto lab, resep dokter dalam bentuk PDF).
     */
    public function files()
    {
        return $this->morphMany(File::class, 'fileable');
    }
}