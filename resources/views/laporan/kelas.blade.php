@extends('kop')
@section('title', 'Laporan Kelas BPJS Pegawai')
@section('judul', 'LAPORAN KELAS BPJS PEGAWAI')
@section('isi')
<table class="info">
  <tr>
    <td>Id Pegawai</td><td>: {{ $pegawai->id_pegawai }}</td>
    <td>Nama Pegawai</td><td>: {{ $pegawai->nama }}</td>
  </tr>
  <tr>
    <td>Golongan Pegawai</td><td>: Golongan {{ $pegawai->golongan }}</td>
    <td>Kelas BPJS</td><td>: {{ $peserta->kelas }}</td>
  </tr>
  <tr>
    <td>Biaya BPJS Per orang</td><td>: Rp {{ number_format($peserta->iuran_perorang, 0, ',', '.') }}</td>
    <td>Total Biaya BPJS</td><td>: Rp {{ number_format($total, 0, ',', '.') }}</td>
  </tr>
</table>

<table class="grid">
  <tr><th>No</th><th>Id Keluarga</th><th>Nama</th><th>TTL</th><th>Jenis Kelamin</th><th>Status</th></tr>
  @forelse($pegawai->keluarga as $i => $k)
  <tr>
    <td>{{ $i + 1 }}</td>
    <td>{{ $k->id_keluarga }}</td>
    <td>{{ $k->nama }}</td>
    <td>{{ $k->tempat_lahir }}, {{ $k->tanggal_lahir->format('d-m-Y') }}</td>
    <td>{{ $k->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
    <td>{{ $k->status }}</td>
  </tr>
  @empty
  <tr><td colspan="6" style="text-align:center">Tidak ada anggota keluarga</td></tr>
  @endforelse
</table>
@endsection