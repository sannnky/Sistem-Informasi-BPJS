<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>@yield('title')</title>
<style>
  body { font-family: "Times New Roman", serif; background:#eee; margin:0; }
  .no-print { padding:12px; text-align:center; }
  .no-print a, .no-print button { margin:0 6px; padding:6px 14px; cursor:pointer; }
  .page { width:210mm; min-height:297mm; margin:10px auto; background:#fff; padding:20mm 18mm; box-sizing:border-box; position:relative; }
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
  @media print { body{background:#fff;} .no-print{display:none;} .page{margin:0; box-shadow:none;} }
</style>
</head>
<body>
<div class="no-print">
  <a href="{{ route('dashboard') }}">← Kembali</a>
  <button onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
</div>
<div class="page">
  <div class="kop"><h2>PT. ABC<br>CABANG PADANG</h2></div>
  <div class="alamat">Jl imam bonjol nomor 345 kecamatan...... Padang, Indonesia</div>
  <div class="garis"></div>
  <h3 class="judul">@yield('judul')</h3>

  @yield('isi')

  <div class="ttd">Padang, {{ now()->year }}<br><br><br><br>Bagian Pegawai</div>
</div>
</body>
</html>