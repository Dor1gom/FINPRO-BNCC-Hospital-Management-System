<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_path',
        'file_type',
        'fileable_id',
        'fileable_type'
    ];

    /**
     * Relasi Polymorphic Induk: File ini milik siapa?
     * Fungsi morphTo() membuat Laravel otomatis mencari tahu apakah file ini
     * milik User (foto profil) atau milik MedicalRecord (lampiran rekam medis).
     */
    public function fileable()
    {
        return $this->morphTo();
    }
}