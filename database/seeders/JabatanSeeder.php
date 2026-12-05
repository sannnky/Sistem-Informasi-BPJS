<?php

namespace Database\Seeders;

use App\Models\AturanKelasBpjs;
use App\Models\Jabatan;
use App\Models\UnitKerja;
use Illuminate\Database\Seeder;

class JabatanSeeder extends Seeder
{
    public function run(): void
    {
        Jabatan::insertOrIgnore([
            ['id_jabatan' => 1, 'nama_jabatan' => 'Manajer Cabang'],
            ['id_jabatan' => 2, 'nama_jabatan' => 'Supervisor'],
            ['id_jabatan' => 3, 'nama_jabatan' => 'Staff Keuangan'],
            ['id_jabatan' => 4, 'nama_jabatan' => 'Staff Admin'],
            ['id_jabatan' => 5, 'nama_jabatan' => 'Office Boy'],
            ['id_jabatan' => 6, 'nama_jabatan' => 'Kepala Bagian'],
            ['id_jabatan' => 7, 'nama_jabatan' => 'Staff SDM'],
            ['id_jabatan' => 8, 'nama_jabatan' => 'Staff IT'],
            ['id_jabatan' => 9, 'nama_jabatan' => 'Satpam'],
        ]);

        UnitKerja::insertOrIgnore([
            ['id_unit_kerja' => 1, 'nama_unit_kerja' => 'Keuangan'],
            ['id_unit_kerja' => 2, 'nama_unit_kerja' => 'Administrasi'],
            ['id_unit_kerja' => 3, 'nama_unit_kerja' => 'Umum'],
            ['id_unit_kerja' => 4, 'nama_unit_kerja' => 'Sumber Daya Manusia'],
            ['id_unit_kerja' => 5, 'nama_unit_kerja' => 'Teknologi Informasi'],
        ]);

        AturanKelasBpjs::insertOrIgnore([
            ['id_jabatan' => 1, 'golongan' => 'IV',  'kelas' => 'Kelas 1'],
            ['id_jabatan' => 2, 'golongan' => 'III', 'kelas' => 'Kelas 2'],
            ['id_jabatan' => 3, 'golongan' => 'II',  'kelas' => 'Kelas 3'],
            ['id_jabatan' => 4, 'golongan' => 'II',  'kelas' => 'Kelas 3'],
            ['id_jabatan' => 5, 'golongan' => 'I',   'kelas' => 'Kelas 3'],
            ['id_jabatan' => 6, 'golongan' => 'IV',  'kelas' => 'Kelas 1'],
            ['id_jabatan' => 7, 'golongan' => 'III', 'kelas' => 'Kelas 2'],
            ['id_jabatan' => 8, 'golongan' => 'III', 'kelas' => 'Kelas 2'],
            ['id_jabatan' => 9, 'golongan' => 'I',   'kelas' => 'Kelas 3'],
        ]);
    }
}