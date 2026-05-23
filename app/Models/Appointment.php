<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'schedule_id',
        'queue_number',
        'status',
        'complaint'
    ];

    /**
     * Relasi Balik (Belongs To): Janji temu ini dibuat oleh siapa?
     * Jawab: Milik satu orang Pasien.
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Relasi Balik (Belongs To): Janji temu ini merujuk ke jadwal yang mana?
     * Jawab: Merujuk ke satu Jadwal (Schedule) tertentu.
     */
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    /**
     * Relasi One-to-One: Satu janji temu akan menghasilkan satu Rekam Medis (Medical Record).
     */
    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class);
    }
}