<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AturanKelasBpjs extends Model
{
    protected $table = 'aturan_kelas_bpjs';
    protected $primaryKey = 'id_jabatan';
    public $incrementing = false;
    public $timestamps = false;
    protected $guarded = [];

    public function jabatan() { return $this->belongsTo(Jabatan::class, 'id_jabatan', 'id_jabatan'); }
}