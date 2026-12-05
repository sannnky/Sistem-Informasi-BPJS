<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Pegawai BPJS</title>
<style>
  body { font-family: "Times New Roman", serif; background:#eee; margin:0; }
  .no-print { padding:12px; text-align:center; }
  .no-print a, .no-print button { margin:0 6px; padding:6px 14px; cursor:pointer; }
  .page { width:210mm; min-height:297mm; margin:10px auto; background:#fff; padding:20mm 18mm; box-sizing:border-box; position:relative; page-break-after:always; }
  .page:last-child { page-break-after:auto; }
  .kop { text-align:center; }
  .kop h2 { margin:0; font-size:19px; line-height:1.3; }
  .alamat { text-align:center; font-style:italic; color:#4472c4; font-size:14px; margin:8px 0 6px; }
  .garis { border-top:3px solid #000; border-bottom:1px solid #000; height:3px; }
  .judul { text-align:center; font-size:19px; margin:12px 0 28px; }
  table.info { border-collapse:collapse; margin-bottom:22px; font-size:15px; }
  table.info td { padding:1px 10px 1px 0; }
  table.grid { width:100%; border-collapse:collapse; font-size:15px; }
  table.grid th, table.grid td { border:1px solid #000; padding:4px 8px; }
  table.grid th { font-weight:normal; text-align:center; }
  .ttd { position:absolute; right:30mm; bottom:35mm; font-size:15px; }
  @media print { body{background:#fff;} .no-print{display:none;} .page{margin:0;} }
</style>
</head>
<body>
<div class="no-print">
  <a href="{{ route('dashboard') }}">← Kembali</a>
  <button onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
</div>

@foreach($daftar as $p)
  @php
    $peserta = $p->peserta;
    $tagihan = $peserta->tagihan->first();
    $totalBiaya = $peserta->iuran_perorang * (1 + $p->keluarga->count());
  @endphp

  {{-- ========== HALAMAN 1: LAPORAN KELAS BPJS PEGAWAI ========== --}}
  <div class="page">
    <div class="kop"><h2>PT. ABC<br>CABANG PADANG</h2></div>
    <div class="alamat">Jl imam bonjol nomor 345 kecamatan...... Padang, Indonesia</div>
    <div class="garis"></div>
    <h3 class="judul">LAPORAN KELAS BPJS PEGAWAI</h3>

    <table class="info">
      <tr>
        <td>Id Pegawai</td><td>: {{ $p->id_pegawai }}</td>
        <td>Nama Pegawai</td><td>: {{ $p->nama }}</td>
      </tr>
      <tr>
        <td>Golongan Pegawai</td><td>: Golongan {{ $p->golongan }}</td>
        <td>Kelas BPJS</td><td>: {{ $peserta->kelas }}</td>
      </tr>
      <tr>
        <td>Biaya BPJS Per orang</td><td>: Rp {{ number_format($peserta->iuran_perorang, 0, ',', '.') }}</td>
        <td>Total Biaya BPJS</td><td>: Rp {{ number_format($totalBiaya, 0, ',', '.') }}</td>
      </tr>
    </table>

    <table class="grid">
      <tr><th>No</th><th>Id Keluarga</th><th>Nama</th><th>TTL</th><th>Jenis Kelamin</th><th>Status</th></tr>
      @forelse($p->keluarga as $i => $k)
      <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $k->id_keluarga }}</td>
        <td>{{ $k->nama }}</td>
        <td>{{ $k->tempat_tanggal_lahir }}</td>
        <td>{{ $k->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
        <td>{{ $k->status }}</td>
      </tr>
      @empty
      <tr><td colspan="6" style="text-align:center">Tidak ada anggota keluarga</td></tr>
      @endforelse
    </table>

    <div class="ttd">Padang, {{ now()->year }}<br><br><br><br>Bagian Pegawai</div>
  </div>

  {{-- ========== HALAMAN 2: LAPORAN TUNJANGAN DAN POTONGAN BPJS ========== --}}
  <div class="page">
    <div class="kop"><h2>PT. ABC<br>CABANG PADANG</h2></div>
    <div class="alamat">Jl imam bonjol nomor 345 kecamatan...... Padang, Indonesia</div>
    <div class="garis"></div>
    <h3 class="judul">LAPORAN TUNJANGAN DAN POTONGAN BPJS</h3>

    <table class="info">
      <tr><td>Id Pegawai</td><td>: {{ $p->id_pegawai }}</td></tr>
      <tr><td>Nama pegawai</td><td>: {{ $p->nama }}</td></tr>
      <tr><td>Golongan Pegawai</td><td>: Golongan {{ $p->golongan }}</td></tr>
      <tr><td>Kelas BPJS</td><td>: {{ $peserta->kelas }}</td></tr>
      <tr><td>Iuran BPJS</td><td>: Rp {{ number_format($peserta->iuran_perorang, 0, ',', '.') }} / orang</td></tr>
      <tr><td>Jumlah Anggota Keluarga</td><td>: {{ $p->keluarga->count() }} orang</td></tr>
      <tr><td>Total Iuran</td><td>: Rp {{ number_format($tagihan->subtotal, 0, ',', '.') }}</td></tr>
      <tr><td>Tunjangan BPJS</td><td>: Rp {{ number_format($tagihan->t_perusahaan, 0, ',', '.') }}</td></tr>
      <tr><td>Potongan BPJS</td><td>: Rp {{ number_format($tagihan->t_pegawai, 0, ',', '.') }}</td></tr>
    </table>

    <div class="ttd">Padang, {{ now()->year }}<br><br><br><br>Bagian Pegawai</div>
  </div>
@endforeach
</body>
</html>