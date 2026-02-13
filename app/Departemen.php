<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Departemen extends Model
{
    protected $table = 'departemens';

    protected $fillable = [
        'nama_departemen'
    ];

    public function karyawan()
    {
        return $this->hasMany(Karyawan::class, 'departemen_id', 'id');
    }
}