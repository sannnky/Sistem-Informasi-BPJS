@extends('kop')
@section('title', 'Laporan Premi Pegawai')
@section('judul', 'LAPORAN PREMI PEGAWAI')
@section('isi')
<style>
  .r { text-align:right; }
  table.grid thead { display:table-header-group; }
  table.grid tr { page-break-inside:avoid; }
  table.grid tfoot td { font-weight:bold; }
</style>

<div style="text-align:center; margin:-16px 0 24px; font-size:15px;">
  Periode : {{ \Carbon\Carbon::createFromFormat('Y-m', $periode)->locale('id')->translatedFormat('F Y') }}
</div>

<table class="grid">
  <thead>
    <tr>
      <th>No</th>
      <th>Id Pegawai</th>
      <th>Nama</th>
      <th>Iuran BPJS</th>
      <th>Ditanggung Perusahaan ({{ $persen }}%)</th>
      <th>Dibayar Pegawai ({{ 100 - $persen }}%)</th>
    </tr>
  </thead>
  <tbody>
    @forelse($tagihan as $i => $t)
    <tr>
      <td style="text-align:center">{{ $i + 1 }}</td>
      <td>{{ $t->peserta->pegawai->nip }}</td>
      <td>{{ $t->peserta->pegawai->nama_pegawai }}</td>
      <td class="r">Rp {{ number_format($t->subtotal, 0, ',', '.') }}</td>
      <td class="r">Rp {{ number_format($t->t_perusahaan, 0, ',', '.') }}</td>
      <td class="r">Rp {{ number_format($t->t_pegawai, 0, ',', '.') }}</td>
    </tr>
    @empty
    <tr><td colspan="6" style="text-align:center">Iuran periode ini belum dihitung</td></tr>
    @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="3">Total Premi ({{ $tagihan->count() }} pegawai)</td>
      <td class="r">Rp {{ number_format($total, 0, ',', '.') }}</td>
      <td class="r">Rp {{ number_format($totalPerusahaan, 0, ',', '.') }}</td>
      <td class="r">Rp {{ number_format($totalPegawai, 0, ',', '.') }}</td>
    </tr>
  </tfoot>
</table>

<div style="height:55mm"></div>
@endsection