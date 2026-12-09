<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketRental extends Model
{
    protected $table = 'paket_rental';

    protected $fillable = ['nama_paket', 
    'jenis_paket', 
    'durasi', 
    'harga', 
    'ketentuan'
    ];

    public function kendaraans()
    {
        return $this->hasMany(Kendaraan::class, 'paket_rental_id');
    }

}