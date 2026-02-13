<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawans';

    protected $fillable = [
        'nik',
        'nama_karyawan',
        'jabatan',
        'departemen_id',
        'no_hp',
        'alamat',
        'status_karyawan'
    ];

    public function departemen()
    {
        return $this->belongsTo(Departemen::class, 'departemen_id', 'id');
    }

    public function logKeluarMasuk()
    {
        return $this->hasMany(LogKeluarMasuk::class, 'karyawan_id', 'id');
    }
}