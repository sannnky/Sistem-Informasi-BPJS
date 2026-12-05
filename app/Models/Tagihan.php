<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $table = 'tagihan';
    protected $primaryKey = 'id_tagihan';
    protected $guarded = [];

    public function peserta() { return $this->belongsTo(PesertaBpjs::class, 'id_peserta', 'id_peserta'); }
}