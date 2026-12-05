<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class KeluargaPegawai extends Model
{
    protected $table = 'keluarga_pegawai';
    protected $primaryKey = 'id_keluarga';
    public $timestamps = false;
    protected $guarded = [];

    public function pegawai() { return $this->belongsTo(Pegawai::class, 'nip', 'nip'); }

    // Alias supaya view (nama, status) tetap jalan
    protected function nama(): Attribute   { return Attribute::get(fn () => $this->nama_anggota); }
    protected function status(): Attribute { return Attribute::get(fn () => $this->hubungan); }
}