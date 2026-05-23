<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Import semua model terkait agar VS Code (Intelephense) tidak memunculkan garis merah
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Notification;
use App\Models\File;

#[Fillable(['name', 'email', 'password', 'role'])] // <-- Sudah ditambah 'role' di sini
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi One-to-One ke profil Doctor
     */
    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }

    /**
     * Relasi One-to-One ke profil Patient
     */
    public function patient()
    {
        return $this->hasOne(Patient::class);
    }

    /**
     * Relasi One-to-Many ke tabel Notifications 
     * Diubah menjadi jamak (ditambah 's') karena hasMany
     */
    public function notifications() 
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Relasi Polymorphic (Morph Many) untuk Foto Profil User
     */
    public function files()
    {
        return $this->morphMany(File::class, 'fileable');
    }
}