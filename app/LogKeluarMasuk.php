<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LogKeluarMasuk extends Model
{
    protected $table = 'log_keluar_masuks';

    protected $fillable = [
        'karyawan_id',
        'user_id',
        'tanggal',
        'jam',
        'status',
        'keterangan'
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}