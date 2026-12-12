<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ekspedisi extends Model
{
     protected $table = 'ekspedisi';

     protected $fillable = [
        'kode_kurir',
        'nama_kurir',
        'jenis_layanan',
        'zona',
        'tarif_per_kg',
        'estimasi_hari',
     ];
}
