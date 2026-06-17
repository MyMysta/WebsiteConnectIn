<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    // Mengizinkan field ini untuk diisi melalui metode create() atau update()
    protected $fillable = [
        'user_id', 
        'nama_lomba', 
        'deskripsi', 
        'poster', 
        'link', 
        'is_featured'
    ];

    /**
     * Relasi: Setiap lomba dimiliki oleh satu user.
     * Menggunakan 'user_id' sebagai foreign key.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}