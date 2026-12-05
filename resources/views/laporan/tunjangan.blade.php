@extends('kop')
@section('title', 'Laporan Tunjangan dan Potongan BPJS')
@section('judul', 'LAPORAN TUNJANGAN DAN POTONGAN BPJS')
@section('isi')
<table class="info">
  <tr><td>Id Pegawai</td><td>: {{ $pegawai->id_pegawai }}</td></tr>
  <tr><td>Nama pegawai</td><td>: {{ $pegawai->nama }}</td></tr>
  <tr><td>Golongan Pegawai</td><td>: Golongan {{ $pegawai->golongan }}</td></tr>
  <tr><td>Kelas BPJS</td><td>: {{ $pegawai->peserta->kelas }}</td></tr>
  <tr><td>Iuran BPJS</td><td>: Rp {{ number_format($pegawai->peserta->iuran_perorang, 0, ',', '.') }} / orang</td></tr>
  <tr><td>Jumlah Anggota Keluarga</td><td>: {{ $pegawai->keluarga->count() }} orang</td></tr>
  <tr><td>Total Iuran</td><td>: Rp {{ number_format($tagihan->subtotal, 0, ',', '.') }}</td></tr>
  <tr><td>Tunjangan BPJS</td><td>: Rp {{ number_format($tagihan->t_perusahaan, 0, ',', '.') }}</td></tr>
  <tr><td>Potongan BPJS</td><td>: Rp {{ number_format($tagihan->t_pegawai, 0, ',', '.') }}</td></tr>
</table>
@endsection