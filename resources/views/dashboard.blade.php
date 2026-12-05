@extends('layouts.app')
@section('title', 'Beranda')

@section('sidebar')
  <div class="side-box">
    <div class="side-title">Periode</div>
    <div class="side-body">
      <form method="GET" action="{{ route('dashboard') }}">
        <input type="month" name="periode" value="{{ $periode }}" onchange="this.form.submit()">
      </form>
    </div>
  </div>

  <div class="side-box">
    <div class="side-title">Perhitungan</div>
    <div class="side-body">
      <form method="POST" action="{{ route('proses.hitung') }}"
            onsubmit="return confirm('Hitung ulang iuran semua pegawai untuk periode ini? Hasil lama akan ditimpa.')">
        @csrf
        <input type="hidden" name="periode" value="{{ $periode }}">
        <label for="persen">Iuran ditanggung perusahaan (%)</label>
        <input id="persen" type="number" name="persen_perusahaan" value="{{ $persen }}" min="0" max="100" step="1">
        <button class="btn btn-block">Hitung Iuran Semua Pegawai</button>
      </form>
      <p class="hint">Menetapkan kelas BPJS dan menghitung iuran seluruh pegawai beserta keluarganya.</p>
    </div>
  </div>

  <div class="side-box">
    <div class="side-title">Laporan</div>
    <div class="side-body">
      <a class="btn-side" href="{{ route('laporan.pegawai.semua', ['periode' => $periode]) }}">
        <b>Laporan Seluruh Pegawai</b><span>Kelas BPJS dan iuran, per pegawai</span>
      </a>
      <a class="btn-side" href="{{ route('laporan.premi', ['periode' => $periode]) }}">
        <b>Rekap Premi</b><span>Total premi semua pegawai</span>
      </a>
    </div>
  </div>
@endsection

@section('content')
<style>
  .stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(170px,1fr)); gap:12px; margin-bottom:20px; }
  .stat { background:#fff; border:1px solid var(--garis); border-top:3px solid var(--navy); padding:12px 14px; }
  .stat small { display:block; color:var(--abu); font-size:12px; margin-bottom:3px; }
  .stat b { font-size:18px; color:var(--navy); }
  .cari { margin-bottom:16px; max-width:360px; }

  table.peg { background:#fff; border:1px solid var(--garis); margin-bottom:20px; }
  table.peg th, table.peg td { font-size:13.5px; }
  .peg-head th { background:var(--navy); color:#fff; padding:0; border:0; font-weight:400; }
  .peg-bar { display:flex; align-items:center; gap:28px; padding:13px 16px; flex-wrap:wrap; }
  .peg-id { flex:1; min-width:220px; }
  .peg-id strong { display:block; font-size:16px; font-weight:600; }
  .peg-id span { font-size:12.5px; color:#aebbd0; }
  .peg-info { display:flex; gap:30px; }
  .peg-info small { display:block; font-size:11px; letter-spacing:.05em; text-transform:uppercase; color:#aebbd0; }
  .peg-info b { font-size:15px; font-weight:600; }
  .peg-act .btn { background:#fff; color:var(--navy); border-color:#fff; }
  .peg-act .btn:hover { background:#e7eef6; }
  .btn-off { opacity:.45; cursor:not-allowed; pointer-events:none; }
  .peg-cols th { background:#eef1f5; font-size:12.5px; }
  .row-peg td { background:#f6f9fc; font-weight:600; }
  table.peg tfoot td { background:#fafbfc; }
  table.peg tfoot tr.total td { background:#eef1f5; font-weight:700; color:var(--navy); }
  .r { text-align:right; }
  .rincian td { color:var(--abu); font-size:12.5px; }
</style>

<h1>Peserta BPJS Kesehatan</h1>
<div class="sub">
  Periode {{ \Carbon\Carbon::createFromFormat('Y-m', $periode)->locale('id')->translatedFormat('F Y') }}
  &middot; Pegawai beserta anggota keluarga yang ditanggung
</div>

<div class="stats">
  <div class="stat"><small>Jumlah Pegawai</small><b>{{ number_format($ringkasan['jml_pegawai'], 0, ',', '.') }}</b></div>
  <div class="stat"><small>Total Peserta (jiwa)</small><b>{{ number_format($ringkasan['jml_peserta'], 0, ',', '.') }}</b></div>
  <div class="stat"><small>Total Iuran</small><b>Rp {{ number_format($ringkasan['total_iuran'], 0, ',', '.') }}</b></div>
  <div class="stat"><small>Ditanggung Perusahaan ({{ $persen }}%)</small><b>Rp {{ number_format($ringkasan['total_perusahaan'], 0, ',', '.') }}</b></div>
  <div class="stat"><small>Dibayar Pegawai ({{ 100 - $persen }}%)</small><b>Rp {{ number_format($ringkasan['total_pegawai'], 0, ',', '.') }}</b></div>
</div>

@if($pegawai->isEmpty())
  <div class="card">Belum ada data pegawai. Tambahkan lewat menu <a href="{{ route('pegawai.index') }}">Data Pegawai</a>.</div>
@else
  @if($ringkasan['total_iuran'] == 0)
    <div class="info">Iuran periode ini belum dihitung. Klik <b>Hitung Iuran Semua Pegawai</b> pada panel di sebelah kiri.</div>
  @endif

  <input class="cari" id="cari" type="search" placeholder="Cari nama atau NIP pegawai...">

  @foreach($pegawai as $p)
    @php
      $ps     = $p->peserta;
      $tg     = $ps?->tagihan->first();
      $iuran  = $ps->iuran_perorang ?? null;
      $jumlah = 1 + $p->keluarga->count();
    @endphp

    <table class="peg" data-cari="{{ strtolower($p->nama_pegawai . ' ' . $p->nip) }}">
      <thead>
        <tr class="peg-head">
          <th colspan="7">
            <div class="peg-bar">
              <div class="peg-id">
                <strong>{{ $p->nama_pegawai }}</strong>
                <span>NIP {{ $p->nip }} &middot; {{ $p->jabatan->nama_jabatan ?? '-' }} &middot; Golongan {{ $p->golongan }}</span>
              </div>
              <div class="peg-info">
                <div><small>Kelas BPJS</small><b>{{ $ps->kelas ?? 'Belum dihitung' }}</b></div>
                <div><small>Iuran per orang</small><b>{{ $iuran ? 'Rp ' . number_format($iuran, 0, ',', '.') : '-' }}</b></div>
              </div>
              <div class="peg-act">
                @if($ps && $tg)
                  <a class="btn btn-sm" href="{{ route('laporan.pegawai', [$p->nip, 'periode' => $periode]) }}">Laporan Pegawai</a>
                @else
                  <span class="btn btn-sm btn-off">Laporan Pegawai</span>
                @endif
              </div>
            </div>
          </th>
        </tr>
        <tr class="peg-cols">
          <th style="width:46px">No</th><th>Id / NIP</th><th>Nama</th><th>TTL</th><th>Jenis Kelamin</th><th>Status</th><th class="r">Iuran</th>
        </tr>
      </thead>

      <tbody>
        <tr class="row-peg">
          <td>1</td>
          <td>{{ $p->nip }}</td>
          <td>{{ $p->nama_pegawai }}</td>
          <td>{{ $p->tanggal_lahir ? \Carbon\Carbon::parse($p->tanggal_lahir)->format('d-m-Y') : '-' }}</td>
          <td>{{ ['L' => 'Laki-laki', 'P' => 'Perempuan'][$p->jenis_kelamin ?? ''] ?? '-' }}</td>
          <td>Pegawai</td>
          <td class="r">{{ $iuran ? 'Rp ' . number_format($iuran, 0, ',', '.') : '-' }}</td>
        </tr>
        @foreach($p->keluarga as $i => $k)
        <tr>
          <td>{{ $i + 2 }}</td>
          <td>{{ $k->id_keluarga }}</td>
          <td>{{ $k->nama }}</td>
          <td>{{ $k->tempat_tanggal_lahir }}</td>
          <td>{{ ['L' => 'Laki-laki', 'P' => 'Perempuan'][$k->jenis_kelamin] ?? '-' }}</td>
          <td>{{ $k->status }}</td>
          <td class="r">{{ $iuran ? 'Rp ' . number_format($iuran, 0, ',', '.') : '-' }}</td>
        </tr>
        @endforeach
      </tbody>

      <tfoot>
        <tr class="total">
          <td colspan="6" class="r">Total iuran ({{ $jumlah }} orang, sebelum tunjangan)</td>
          <td class="r">{{ $iuran ? 'Rp ' . number_format($iuran * $jumlah, 0, ',', '.') : '-' }}</td>
        </tr>
        @if($tg)
        <tr class="rincian">
          <td colspan="6" class="r">Tunjangan perusahaan ({{ $persen }}%)</td>
          <td class="r">Rp {{ number_format($tg->t_perusahaan, 0, ',', '.') }}</td>
        </tr>
        <tr class="rincian">
          <td colspan="6" class="r">Potongan pegawai ({{ 100 - $persen }}%)</td>
          <td class="r">Rp {{ number_format($tg->t_pegawai, 0, ',', '.') }}</td>
        </tr>
        @endif
      </tfoot>
    </table>
  @endforeach
@endif

<script>
  // Pencarian sederhana (berguna kalau pegawainya banyak)
  const cari = document.getElementById('cari');
  if (cari) {
    cari.addEventListener('input', function () {
      const q = this.value.trim().toLowerCase();
      document.querySelectorAll('table.peg').forEach(function (t) {
        t.style.display = t.dataset.cari.includes(q) ? '' : 'none';
      });
    });
  }
</script>
@endsection