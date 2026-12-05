<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    protected $table = 'unit_kerja';
    protected $primaryKey = 'id_unit_kerja';
    public $timestamps = false;
    protected $guarded = [];

    public function pegawai() { return $this->hasMany(Pegawai::class, 'id_unit_kerja', 'id_unit_kerja'); }
}