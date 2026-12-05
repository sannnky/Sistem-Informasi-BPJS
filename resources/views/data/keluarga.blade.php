@extends('layouts.app')
@section('title', 'Data Keluarga')
@section('content')
<h1>Data Keluarga Pegawai</h1>
<div class="sub">Anggota keluarga yang ditanggung BPJS (istri/suami dan anak).</div>

<div class="card">
  <h3>Input Anggota Keluarga</h3>
  <form method="POST" action="{{ route('keluarga.store') }}">
    @csrf
    <div class="grid2">
      <div>
        <label>Pegawai</label>
        <select name="nip" required>
          <option value="">Pilih pegawai</option>
          @foreach($pegawai as $p)
            <option value="{{ $p->nip }}" @selected(old('nip') == $p->nip)>{{ $p->nip }} - {{ $p->nama_pegawai }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label>Nama Anggota</label>
        <input name="nama_anggota" value="{{ old('nama_anggota') }}" placeholder="Nama lengkap" required>
      </div>
      <div>
        <label>Hubungan</label>
        <select name="hubungan" required>
          @foreach(['Istri', 'Suami', 'Anak'] as $h)
            <option @selected(old('hubungan') == $h)>{{ $h }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" required>
          <option value="L" @selected(old('jenis_kelamin') == 'L')>Laki-laki</option>
          <option value="P" @selected(old('jenis_kelamin') == 'P')>Perempuan</option>
        </select>
      </div>
      <div>
        <label>Tempat Lahir</label>
        <input name="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="contoh: Padang" required>
      </div>
      <div>
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
      </div>
    </div>
    <button class="btn">Simpan Anggota</button>
  </form>
</div>

<div class="card">
  <h3>Daftar Anggota Keluarga ({{ $daftar->count() }})</h3>
  <table>
    <tr><th>Pegawai</th><th>Anggota</th><th>Hubungan</th><th>TTL</th><th>Jenis Kelamin</th><th></th></tr>
    @forelse($daftar as $k)
    <tr>
      <td>{{ $k->pegawai->nama_pegawai ?? '-' }}<br><small style="color:#667085">{{ $k->nip }}</small></td>
      <td>{{ $k->nama_anggota }}</td>
      <td><span class="badge">{{ $k->hubungan }}</span></td>
      <td>{{ $k->tempat_tanggal_lahir }}</td>
      <td>{{ ['L' => 'Laki-laki', 'P' => 'Perempuan'][$k->jenis_kelamin] ?? '-' }}</td>
      <td>
        <form method="POST" action="{{ route('keluarga.destroy', $k->id_keluarga) }}" style="display:inline"
              onsubmit="return confirm('Hapus anggota keluarga ini?')">
          @csrf @method('DELETE')
          <button class="btn-hapus">Hapus</button>
        </form>
      </td>
    </tr>
    @empty
    <tr><td colspan="6" style="text-align:center;color:#667085">Belum ada data keluarga</td></tr>
    @endforelse
  </table>
</div>
@endsection