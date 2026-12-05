<?php

namespace App\Http\Controllers;

use App\Models\AturanKelasBpjs;
use App\Models\Jabatan;
use App\Models\KeluargaPegawai;
use App\Models\Pegawai;
use App\Models\UnitKerja;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DataController extends Controller
{
    private const PESAN_HITUNG_ULANG = 'Klik "Hitung Iuran Semua Pegawai" di Beranda agar laporan ikut diperbarui.';

    // ================= PEGAWAI =================
    public function pegawai()
    {
        return view('data.pegawai', [
            'daftar'  => Pegawai::with(['jabatan', 'unitKerja'])->withCount('keluarga')->orderBy('nip')->get(),
            'jabatan' => Jabatan::orderBy('nama_jabatan')->get(),
            'unit'    => UnitKerja::orderBy('nama_unit_kerja')->get(),
        ]);
    }

    public function pegawaiStore(Request $r)
    {
        $data = $r->validate([
            'nip'               => 'required|max:20|unique:pegawai,nip',
            'nama_pegawai'      => 'required|max:255',
            'tanggal_lahir'     => 'nullable|date|before_or_equal:today',
            'jenis_kelamin'     => 'nullable|in:L,P',
            'id_jabatan'        => 'required|exists:jabatan,id_jabatan',
            'id_unit_kerja'     => 'required|exists:unit_kerja,id_unit_kerja',
            'status_perkawinan' => 'required|in:Belum Menikah,Menikah,Cerai',
            'tanggal_lahir' => 'nullable|date|before_or_equal:today',
            'jenis_kelamin' => 'nullable|in:L,P',
        ], [
            'nip.unique'   => 'NIP tersebut sudah terdaftar.',
            'nip.required' => 'NIP wajib diisi.',
        ]);

        Pegawai::create($data);

        return back()->with('ok', "Pegawai {$data['nama_pegawai']} berhasil disimpan. " . self::PESAN_HITUNG_ULANG);
    }

    public function pegawaiDestroy($nip)
    {
        Pegawai::findOrFail($nip)->delete(); // keluarga, peserta, dan tagihan ikut terhapus (cascade)

        return back()->with('ok', 'Pegawai beserta keluarga dan data BPJS-nya sudah dihapus. ' . self::PESAN_HITUNG_ULANG);
    }

    // ================= KELUARGA =================
    public function keluarga()
    {
        return view('data.keluarga', [
            'daftar'  => KeluargaPegawai::with('pegawai')->orderBy('nip')->orderBy('id_keluarga')->get(),
            'pegawai' => Pegawai::orderBy('nama_pegawai')->get(),
        ]);
    }

    public function keluargaStore(Request $r)
    {
        $v = $r->validate([
            'nip'           => 'required|exists:pegawai,nip',
            'nama_anggota'  => 'required|max:255',
            'hubungan'      => 'required|in:Istri,Suami,Anak',
            'tempat_lahir'  => 'required|max:100',
            'tanggal_lahir' => 'required|date|before_or_equal:today',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        KeluargaPegawai::create([
            'nip'                  => $v['nip'],
            'nama_anggota'         => $v['nama_anggota'],
            'hubungan'             => $v['hubungan'],
            // digabung jadi 1 kolom sesuai ERD Personalia, contoh: "Padang, 12-05-1990"
            'tempat_tanggal_lahir' => $v['tempat_lahir'] . ', ' . Carbon::parse($v['tanggal_lahir'])->format('d-m-Y'),
            'jenis_kelamin'        => $v['jenis_kelamin'],
        ]);

        return back()->with('ok', "Anggota keluarga {$v['nama_anggota']} berhasil disimpan. " . self::PESAN_HITUNG_ULANG);
    }

    public function keluargaDestroy($id)
    {
        KeluargaPegawai::findOrFail($id)->delete();

        return back()->with('ok', 'Anggota keluarga dihapus. ' . self::PESAN_HITUNG_ULANG);
    }

    // ================= ATURAN KELAS =================
    public function aturan()
    {
        return view('data.aturan', [
            'jabatan' => Jabatan::orderBy('id_jabatan')->get(),
            'aturan'  => AturanKelasBpjs::all()->keyBy('id_jabatan'),
        ]);
    }

    public function aturanStore(Request $r)
    {
        $v = $r->validate([
            'id_jabatan' => 'required|exists:jabatan,id_jabatan',
            'golongan'   => 'required|in:I,II,III,IV',
            'kelas'      => 'required|in:Kelas 1,Kelas 2,Kelas 3',
        ]);

        AturanKelasBpjs::updateOrCreate(
            ['id_jabatan' => $v['id_jabatan']],
            ['golongan' => $v['golongan'], 'kelas' => $v['kelas']]
        );

        return back()->with('ok', 'Aturan kelas disimpan. ' . self::PESAN_HITUNG_ULANG);
    }
}