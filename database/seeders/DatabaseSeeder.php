<?php

namespace Database\Seeders;

use App\Models\KeluargaPegawai;
use App\Models\Pegawai;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(JabatanSeeder::class);

        $pegawai = [
            ['P001', 'Budi Santoso', 3, 1, 'Menikah'],
            ['P002', 'Siti Rahma', 4, 2, 'Menikah'],
            ['P003', 'Andi Pratama', 1, 1, 'Menikah'],
            ['P004', 'Dewi Lestari', 5, 3, 'Belum Menikah'],
            ['P005', 'Rudi Hartono', 2, 4, 'Menikah'],
            ['P006', 'Maya Pratama', 6, 5, 'Menikah'],
            ['P007', 'Fajar Nugroho', 7, 1, 'Belum Menikah'],
            ['P008', 'Salsa Putri', 8, 2, 'Belum Menikah'],
            ['P009', 'Agus Santoso', 9, 3, 'Menikah'],
            ];
        foreach ($pegawai as [$nip, $nama, $idJabatan, $idUnitKerja, $statusPerkawinan]) {
            Pegawai::create([
                'nip' => $nip,
                'nama_pegawai' => $nama,
                'id_jabatan' => $idJabatan,
                'id_unit_kerja' => $idUnitKerja,
                'status_perkawinan' => $statusPerkawinan,
            ]);
        }

        $keluarga = [
            ['P001', 'Ani Santoso', 'Istri', 'Padang, 12-05-1990', 'P'],
            ['P001', 'Raka Santoso', 'Anak', 'Padang, 20-03-2015', 'L'],
            ['P001', 'Nia Santoso', 'Anak', 'Padang, 09-08-2018', 'P'],
            ['P002', 'Rudi Hartono', 'Suami', 'Bukittinggi, 30-01-1991', 'L'],
            ['P003', 'Maya Pratama', 'Istri', 'Padang, 02-11-1985', 'P'],
            ['P003', 'Fajar Pratama', 'Anak', 'Padang, 14-06-2010', 'L'],
            ['P003', 'Salsa Pratama', 'Anak', 'Padang, 25-09-2013', 'P'],
            ['P004', 'Dewi Lestari', 'Istri', 'Padang, 05-02-1992', 'P'],
            ['P005', 'Siti Rahma', 'Istri', 'Padang, 18-07-1988', 'P'],
            ['P005', 'Andi Santoso', 'Anak', 'Padang, 12-12-2012', 'L'],
            ['P006', 'Maya Pratama', 'Istri', 'Padang, 22-03-1990', 'P'],
            ['P007', 'Fajar Nugroho', 'Istri', 'Padang, 10-10-1995', 'P'],
            ['P008', 'Salsa Putri', 'Istri', 'Padang, 15-05-1993', 'P'],
            ['P009', 'Agus Santoso', 'Istri', 'Padang, 28-08-1987', 'P'],
            ];
        foreach ($keluarga as [$nip, $nama, $hubungan, $tempatTanggalLahir, $jenisKelamin]) {
            KeluargaPegawai::create([
                'nip' => $nip,
                'nama_anggota' => $nama,
                'hubungan' => $hubungan,
                'tempat_tanggal_lahir' => $tempatTanggalLahir,
                'jenis_kelamin' => $jenisKelamin,
            ]);
        }
    }
}