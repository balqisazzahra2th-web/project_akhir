<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    protected $table = 'tarif';
    protected $fillable = ['kendaraan_id', 'harga'];
    
    public function kendaraan() {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id');
    }
}
