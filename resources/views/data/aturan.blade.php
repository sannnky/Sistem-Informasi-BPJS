@extends('layouts.app')
@section('title', 'Aturan Kelas')
@section('content')
<h1>Aturan Kelas BPJS</h1>
<div class="sub">Tentukan golongan dan kelas BPJS untuk tiap jabatan. Menyimpan ulang akan menimpa aturan lama.</div>

<div class="card">
  <h3>Atur Kelas per Jabatan</h3>
  <form method="POST" action="{{ route('aturan.store') }}">
    @csrf
    <div class="grid2">
      <div>
        <label>Jabatan</label>
        <select name="id_jabatan" required>
          <option value="">Pilih jabatan</option>
          @foreach($jabatan as $j)
            <option value="{{ $j->id_jabatan }}" @selected(old('id_jabatan') == $j->id_jabatan)>{{ $j->nama_jabatan }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label>Golongan</label>
        <select name="golongan" required>
          @foreach(['I', 'II', 'III', 'IV'] as $g)
            <option @selected(old('golongan') == $g)>{{ $g }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label>Kelas BPJS</label>
        <select name="kelas" required>
          @foreach(['Kelas 1', 'Kelas 2', 'Kelas 3'] as $kl)
            <option @selected(old('kelas') == $kl)>{{ $kl }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <button class="btn">Simpan Aturan</button>
  </form>
</div>

<div class="card">
  <h3>Aturan Saat Ini</h3>
  <table>
    <tr><th>Jabatan</th><th>Golongan</th><th>Kelas BPJS</th><th>Iuran per orang</th></tr>
    @foreach($jabatan as $j)
      @php $a = $aturan[$j->id_jabatan] ?? null; @endphp
      <tr>
        <td>{{ $j->nama_jabatan }}</td>
        @if($a)
          <td>{{ $a->golongan }}</td>
          <td><span class="badge">{{ $a->kelas }}</span></td>
          <td>Rp {{ number_format(\App\Http\Controllers\BpjsController::IURAN_BY_KELAS[$a->kelas] ?? 0, 0, ',', '.') }}</td>
        @else
          <td colspan="3"><span class="badge badge-abu">belum diatur (default Kelas 3)</span></td>
        @endif
      </tr>
    @endforeach
  </table>
</div>
@endsection