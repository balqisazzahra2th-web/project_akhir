<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    
    protected $fillable = [
        'plat_nomor', 
        'kendaraan_id', 
        'area_id', 
        'jam_masuk', 
        'jam_keluar', 
        'total_bayar'
    ];

    public function kendaraan() {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id');
    }

    public function area() {
        return $this->belongsTo(AreaParkir::class, 'area_id');
    }
}
