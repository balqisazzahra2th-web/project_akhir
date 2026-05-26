<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LogAktivitas extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'log_aktivitas';

    public function user() {
        return $this->belongsTo(User::class);
    }

    public static function catat($aksi, $keterangan) {
        if (auth()->check()) {
            self::create([
                'user_id' => auth()->id(),
                'aksi' => $aksi,
                'keterangan' => $keterangan
            ]);
        }
    }
}
