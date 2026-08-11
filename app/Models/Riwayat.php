<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Riwayat extends Model
{
    use HasFactory;

    protected $table = 'riwayat';

    protected $fillable = [
        'inventaris_id',
        'user_id',
        'aktivitas',
        'tanggal',
        'keterangan'
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi ke Inventaris
    |--------------------------------------------------------------------------
    */

    public function inventaris()
    {
        return $this->belongsTo(Inventaris::class, 'inventaris_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi ke User
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}