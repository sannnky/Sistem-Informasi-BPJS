@extends('layouts.app')
@section('title', 'Data Pegawai')
@section('content')
<h1>👤 Data Pegawai</h1>
<div class="sub">Aslinya data ini dari SI Personalia. Input di sini untuk simulasi / data awal.</div>

<div class="card">
  <h3>➕ Input Pegawai Baru</h3>
  <form method="POST" action="{{ route('pegawai.store') }}">
    @csrf
    <div class="grid2">
      <div>
        <label>NIP</label>
        <input name="nip" value="{{ old('nip') }}" placeholder="contoh: NIP005" required>
      </div>
      <div>
        <label>Nama Pegawai</label>
        <input name="nama_pegawai" value="{{ old('nama_pegawai') }}" placeholder="Nama lengkap" required>
      </div>
      <div>
        <label>Jabatan</label>
        <select name="id_jabatan" required>
          <option value="">— pilih jabatan —</option>
          @foreach($jabatan as $j)
            <option value="{{ $j->id_jabatan }}" @selected(old('id_jabatan') == $j->id_jabatan)>{{ $j->nama_jabatan }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label>Unit Kerja</label>
        <select name="id_unit_kerja" required>
          <option value="">— pilih unit kerja —</option>
          @foreach($unit as $u)
            <option value="{{ $u->id_unit_kerja }}" @selected(old('id_unit_kerja') == $u->id_unit_kerja)>{{ $u->nama_unit_kerja }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label>Status Perkawinan</label>
        <select name="status_perkawinan" required>
          @foreach(['Belum Menikah', 'Menikah', 'Cerai'] as $s)
            <option @selected(old('status_perkawinan') == $s)>{{ $s }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <button class="btn">💾 Simpan Pegawai</button>
  </form>
</div>

<div class="card">
  <h3>Daftar Pegawai ({{ $daftar->count() }})</h3>
  <table>
    <tr><th>NIP</th><th>Nama</th><th>Jabatan</th><th>Unit Kerja</th><th>Status</th><th>Keluarga</th><th></th></tr>
    @forelse($daftar as $p)
    <tr>
      <td>{{ $p->nip }}</td>
      <td>{{ $p->nama_pegawai }}</td>
      <td>{{ $p->jabatan->nama_jabatan ?? '-' }}</td>
      <td>{{ $p->unitKerja->nama_unit_kerja ?? '-' }}</td>
      <td>{{ $p->status_perkawinan }}</td>
      <td><span class="badge">{{ $p->keluarga_count }} orang</span></td>
      <td>
        <form method="POST" action="{{ route('pegawai.destroy', $p->nip) }}" style="display:inline"
              onsubmit="return confirm('Hapus pegawai ini beserta keluarga dan data BPJS-nya?')">
          @csrf @method('DELETE')
          <button class="btn-hapus">🗑️ Hapus</button>
        </form>
      </td>
    </tr>
    @empty
    <tr><td colspan="7" style="text-align:center;color:#6b7280">Belum ada data pegawai</td></tr>
    @endforelse
  </table>
</div>
@endsection