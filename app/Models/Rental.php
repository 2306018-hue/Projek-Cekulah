<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    // Nama tabel kita 'rentals'
    protected $table = 'rentals';

    protected $fillable = [
        'plat_nomor',
        'nama_mobil',
        'harga_sewa',
        'status'
    ];
}