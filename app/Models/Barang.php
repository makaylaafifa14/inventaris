<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Barang extends Model
{

    use HasFactory;


    protected $fillable = [

        'kode_barang',
        'nama_barang',
        'kategori_id',
        'supplier_id',
        'merk',
        'spesifikasi',
        'harga',
        'satuan',
        'foto'

    ];



    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }



    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }



    public function inventaris()
    {
        return $this->hasMany(Inventaris::class);
    }

}