<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'is_read'
    ];

    /**
     * Mengubah tipe data is_read dari database (0/1) menjadi boolean (true/false) di Laravel.
     */
    protected $casts = [
        'is_read' => 'boolean',
    ];

    /**
     * Relasi Balik (Belongs To): Notifikasi ini ditujukan untuk user siapa?
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}