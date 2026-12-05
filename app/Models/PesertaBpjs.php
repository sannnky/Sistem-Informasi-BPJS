<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesertaBpjs extends Model
{
    protected $table = 'peserta_bpjs';
    protected $primaryKey = 'id_peserta';
    protected $guarded = [];

    public function pegawai() { return $this->belongsTo(Pegawai::class, 'nip', 'nip'); }
    public function tagihan() { return $this->hasMany(Tagihan::class, 'id_peserta', 'id_peserta'); }
}