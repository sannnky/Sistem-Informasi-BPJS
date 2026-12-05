<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // ===== Replika tabel Personalia & Keluarga =====
        Schema::create('jabatan', function (Blueprint $t) {
            $t->increments('id_jabatan');
            $t->string('nama_jabatan');
        });

        Schema::create('unit_kerja', function (Blueprint $t) {
            $t->increments('id_unit_kerja');
            $t->string('nama_unit_kerja');
        });

        Schema::create('pegawai', function (Blueprint $t) {
            $t->string('nip', 20)->primary();
            $t->string('nama_pegawai');
            $t->date('tanggal_lahir')->nullable();
            $t->string('jenis_kelamin', 1)->nullable();
            $t->unsignedInteger('id_jabatan');
            $t->unsignedInteger('id_unit_kerja');
            $t->string('status_perkawinan');
            $t->foreign('id_jabatan')->references('id_jabatan')->on('jabatan');
            $t->foreign('id_unit_kerja')->references('id_unit_kerja')->on('unit_kerja');
        });

        Schema::create('keluarga_pegawai', function (Blueprint $t) {
            $t->increments('id_keluarga');
            $t->string('nip', 20);
            $t->string('nama_anggota');
            $t->string('hubungan');
            $t->string('tempat_tanggal_lahir');
            $t->string('jenis_kelamin', 1)->nullable();
            $t->foreign('nip')->references('nip')->on('pegawai')->cascadeOnDelete();
        });

        // ===== Tabel milik SI BPJS =====
        Schema::create('aturan_kelas_bpjs', function (Blueprint $t) {
            $t->unsignedInteger('id_jabatan')->primary();
            $t->string('golongan', 5);
            $t->string('kelas', 10);
            $t->foreign('id_jabatan')->references('id_jabatan')->on('jabatan')->cascadeOnDelete();
        });

        Schema::create('peserta_bpjs', function (Blueprint $t) {
            $t->id('id_peserta');
            $t->string('nip', 20)->unique();
            $t->string('kelas', 10);
            $t->decimal('iuran_perorang', 12, 2);
            $t->timestamps();
            $t->foreign('nip')->references('nip')->on('pegawai')->cascadeOnDelete();
        });

        Schema::create('tagihan', function (Blueprint $t) {
            $t->id('id_tagihan');
            $t->unsignedBigInteger('id_peserta');
            $t->foreign('id_peserta')->references('id_peserta')->on('peserta_bpjs')->cascadeOnDelete();
            $t->string('periode', 7);
            $t->decimal('subtotal', 12, 2);
            $t->decimal('t_perusahaan', 12, 2);
            $t->decimal('t_pegawai', 12, 2);
            $t->timestamps();
            $t->unique(['id_peserta', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
        Schema::dropIfExists('peserta_bpjs');
        Schema::dropIfExists('aturan_kelas_bpjs');
        Schema::dropIfExists('keluarga_pegawai');
        Schema::dropIfExists('pegawai');
        Schema::dropIfExists('unit_kerja');
        Schema::dropIfExists('jabatan');
    }
};