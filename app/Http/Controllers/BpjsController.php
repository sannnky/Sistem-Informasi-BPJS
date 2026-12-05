<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\PesertaBpjs;
use App\Models\Tagihan;
use Illuminate\Http\Request;

class BpjsController extends Controller
{
    const IURAN_BY_KELAS = ['Kelas 1' => 150000, 'Kelas 2' => 100000, 'Kelas 3' => 42000];
    const PERSEN_DEFAULT = 60; // % iuran yang ditanggung perusahaan

    private function periode(Request $request): string
    {
        $p = (string) $request->query('periode');
        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $p) ? $p : now()->format('Y-m');
    }

    private function persenAktif($tagihan): int
    {
        $t = $tagihan->first();
        return ($t && $t->subtotal > 0) ? (int) round($t->t_perusahaan / $t->subtotal * 100) : self::PERSEN_DEFAULT;
    }

    // ===== Halaman utama =====
    public function index(Request $request)
    {
        $periode = $this->periode($request);

        $pegawai = Pegawai::with([
            'jabatan', 'keluarga', 'aturanKelas',
            'peserta.tagihan' => fn ($q) => $q->where('periode', $periode),
        ])->orderBy('nip')->get();

        $tagihan = $pegawai->map(fn ($p) => $p->peserta?->tagihan->first())->filter();

        $ringkasan = [
            'jml_pegawai'     => $pegawai->count(),
            'jml_peserta'     => $pegawai->sum(fn ($p) => 1 + $p->keluarga->count()),
            'total_iuran'     => $tagihan->sum('subtotal'),
            'total_perusahaan' => $tagihan->sum('t_perusahaan'),
            'total_pegawai'   => $tagihan->sum('t_pegawai'),
        ];
        $persen = $this->persenAktif($tagihan);

        return view('dashboard', compact('pegawai', 'periode', 'ringkasan', 'persen'));
    }

    // ===== Tombol: Hitung Iuran Semua Pegawai (tetapkan kelas + hitung tagihan) =====
    public function hitungSemua(Request $request)
    {
        $data = $request->validate([
            'periode'           => 'required|date_format:Y-m',
            'persen_perusahaan' => 'required|numeric|min:0|max:100',
        ]);
        $persen = $data['persen_perusahaan'] / 100;

        foreach (Pegawai::with(['aturanKelas', 'keluarga'])->get() as $p) {
            $kelas = $p->aturanKelas->kelas ?? 'Kelas 3'; // default kalau jabatan belum punya aturan
            $iuran = self::IURAN_BY_KELAS[$kelas];

            $peserta = PesertaBpjs::updateOrCreate(
                ['nip' => $p->nip],
                ['kelas' => $kelas, 'iuran_perorang' => $iuran]
            );

            $subtotal   = $iuran * (1 + $p->keluarga->count()); // pegawai + keluarga
            $perusahaan = round($subtotal * $persen);

            Tagihan::updateOrCreate(
                ['id_peserta' => $peserta->id_peserta, 'periode' => $data['periode']],
                ['subtotal' => $subtotal, 't_perusahaan' => $perusahaan, 't_pegawai' => $subtotal - $perusahaan]
            );
        }

        return redirect()->route('dashboard', ['periode' => $data['periode']])
            ->with('ok', 'Iuran seluruh pegawai periode ' . $data['periode'] . ' berhasil dihitung.');
    }

    // ===== Laporan 1: kelas BPJS pegawai dan keluarganya =====
    public function laporanKelas($id)
    {
        $pegawai = Pegawai::with(['keluarga', 'peserta'])->findOrFail($id);
        abort_if(!$pegawai->peserta, 404, 'Kelas BPJS belum ditetapkan. Klik "Hitung Iuran Semua Pegawai" dulu di halaman utama.');
        $peserta = $pegawai->peserta;
        $total   = $peserta->iuran_perorang * (1 + $pegawai->keluarga->count());
        return view('laporan.kelas', compact('pegawai', 'peserta', 'total'));
    }

    // ===== Laporan 2: iuran pegawai (tunjangan dan potongan) =====
    public function laporanTunjangan($id, Request $request)
    {
        $periode = $this->periode($request);
        $pegawai = Pegawai::with(['keluarga', 'peserta'])->findOrFail($id);
        $tagihan = $pegawai->peserta?->tagihan()->where('periode', $periode)->first();
        abort_if(!$tagihan, 404, 'Iuran periode ini belum dihitung. Klik "Hitung Iuran Semua Pegawai" dulu di halaman utama.');
        return view('laporan.tunjangan', compact('pegawai', 'tagihan', 'periode'));
    }

    // ===== Laporan 1 + 2 digabung: per pegawai ($id) atau semua pegawai =====
    public function laporanPegawai(Request $request, $id = null)
    {
        $periode = $this->periode($request);

        $query = Pegawai::with([
            'keluarga', 'aturanKelas',
            'peserta.tagihan' => fn ($q) => $q->where('periode', $periode),
        ])->orderBy('nip');

        if ($id) {
            $query->where('nip', $id);
        }

        $daftar = $query->get()->filter(fn ($p) => $p->peserta && $p->peserta->tagihan->first());

        abort_if($daftar->isEmpty(), 404, 'Iuran periode ini belum dihitung. Klik "Hitung Iuran Semua Pegawai" dulu di halaman utama.');

        return view('laporan.pegawai', compact('daftar', 'periode'));
    }

    // ===== Laporan 3: rekap premi seluruh pegawai =====
    public function laporanPremi(Request $request)
    {
        $periode = $this->periode($request);

        $tagihan = Tagihan::with('peserta.pegawai')
            ->where('periode', $periode)->get()
            ->sortBy('peserta.nip')->values();

        $total           = $tagihan->sum('subtotal');
        $totalPerusahaan = $tagihan->sum('t_perusahaan');
        $totalPegawai    = $tagihan->sum('t_pegawai');
        $persen          = $this->persenAktif($tagihan);

        return view('laporan.premi', compact('tagihan', 'periode', 'total', 'totalPerusahaan', 'totalPegawai', 'persen'));
    }
}