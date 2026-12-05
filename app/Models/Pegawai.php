<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';
    protected $primaryKey = 'nip';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $guarded = [];

    public function jabatan()     { return $this->belongsTo(Jabatan::class, 'id_jabatan', 'id_jabatan'); }
    public function unitKerja()   { return $this->belongsTo(UnitKerja::class, 'id_unit_kerja', 'id_unit_kerja'); }
    public function keluarga()    { return $this->hasMany(KeluargaPegawai::class, 'nip', 'nip'); }
    public function peserta()     { return $this->hasOne(PesertaBpjs::class, 'nip', 'nip'); }
    public function aturanKelas() { return $this->hasOne(AturanKelasBpjs::class, 'id_jabatan', 'id_jabatan'); }

    // Alias supaya view (id_pegawai, nama, golongan) tetap jalan
    protected function idPegawai(): Attribute { return Attribute::get(fn () => $this->nip); }
    protected function nama(): Attribute      { return Attribute::get(fn () => $this->nama_pegawai); }
    protected function golongan(): Attribute  { return Attribute::get(fn () => $this->aturanKelas->golongan ?? '-'); }
}