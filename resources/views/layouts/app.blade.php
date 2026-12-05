<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') | SI BPJS PT. ABC</title>
<style>
  :root {
    --navy:#10253f; --navy2:#1b3a5e; --biru:#1f4e79; --aksen:#2f8f5b;
    --garis:#d6dbe3; --bg:#f3f5f8; --teks:#1c2430; --abu:#667085;
  }
  * { box-sizing:border-box; }
  body { margin:0; font-family:"Segoe UI", Roboto, Arial, sans-serif; background:var(--bg); color:var(--teks); font-size:14px; line-height:1.45; }
  a { color:var(--biru); }

  /* ===== Header ===== */
  .wrap { max-width:1320px; margin:0 auto; padding:0 24px; }
  .topbar { background:var(--navy); color:#aebbd0; font-size:12px; }
  .topbar .wrap { display:flex; justify-content:space-between; padding-top:7px; padding-bottom:7px; }
  header.site { background:#fff; border-bottom:1px solid var(--garis); position:sticky; top:0; z-index:10; }
  header.site .wrap { display:flex; align-items:center; justify-content:space-between; height:68px; }
  .brand { display:flex; align-items:center; gap:14px; text-decoration:none; color:var(--navy); }
  .logo { width:46px; height:46px; background:var(--navy); color:#fff; display:flex; align-items:center; justify-content:center;
          font-weight:700; font-size:15px; letter-spacing:.06em; border-bottom:4px solid var(--aksen); }
  .brand-text strong { display:block; font-size:19px; letter-spacing:.02em; line-height:1.1; }
  .brand-text small { color:var(--abu); font-size:12.5px; }
  nav.menu { display:flex; height:100%; }
  nav.menu a { display:flex; align-items:center; padding:0 20px; color:#344054; text-decoration:none; font-size:14.5px; border-bottom:3px solid transparent; }
  nav.menu a:hover { color:var(--navy); background:#f6f8fb; }
  nav.menu a.aktif { color:var(--navy); font-weight:600; border-bottom-color:var(--aksen); }

  /* ===== Layout ===== */
  .layout { max-width:1320px; margin:0 auto; padding:26px 24px 60px; display:flex; gap:26px; align-items:flex-start; }
  aside.side { width:280px; flex-shrink:0; position:sticky; top:94px; }
  main { flex:1; min-width:0; }

  .side-box { background:#fff; border:1px solid var(--garis); margin-bottom:14px; }
  .side-title { background:#eef1f5; border-bottom:1px solid var(--garis); padding:9px 14px; font-size:11.5px; font-weight:700; letter-spacing:.07em; text-transform:uppercase; color:#475467; }
  .side-body { padding:14px; }
  .hint { color:var(--abu); font-size:12.5px; margin:10px 0 0; }
  .btn-side { display:block; padding:10px 12px; border:1px solid var(--garis); background:#fff; color:var(--teks); text-decoration:none; margin-bottom:8px; }
  .btn-side:last-child { margin-bottom:0; }
  .btn-side:hover { border-color:var(--biru); color:var(--biru); }
  .btn-side b { display:block; font-weight:600; }
  .btn-side span { font-size:12.5px; color:var(--abu); }

  /* ===== Elemen umum (dipakai juga halaman Data) ===== */
  h1 { margin:0 0 4px; font-size:22px; color:var(--navy); }
  .sub { color:var(--abu); margin-bottom:20px; }
  .card { background:#fff; border:1px solid var(--garis); padding:20px; margin-bottom:18px; }
  .card h3 { margin:0 0 14px; font-size:15px; color:var(--navy); padding-bottom:10px; border-bottom:1px solid var(--garis); }
  .grid2 { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:14px; margin-bottom:16px; }
  label { display:block; font-size:12.5px; font-weight:600; margin-bottom:5px; color:#344054; }
  input, select { width:100%; padding:8px 10px; border:1px solid #c4cad4; border-radius:2px; font:inherit; background:#fff; }
  input:focus, select:focus { outline:none; border-color:var(--biru); box-shadow:0 0 0 2px #cfe0f1; }
  .btn { display:inline-block; background:var(--biru); color:#fff; border:1px solid var(--biru); padding:9px 18px; border-radius:2px; cursor:pointer; font:inherit; text-decoration:none; }
  .btn:hover { background:var(--navy2); }
  .btn-block { width:100%; margin-top:12px; text-align:center; }
  .btn-sm { padding:6px 14px; font-size:13px; }
  .btn-hapus { background:#fff; color:#b42318; border:1px solid #e4b4af; padding:4px 11px; border-radius:2px; cursor:pointer; font-size:13px; }
  .btn-hapus:hover { background:#fef3f2; }
  table { width:100%; border-collapse:collapse; }
  th, td { padding:9px 10px; border-bottom:1px solid var(--garis); text-align:left; }
  th { background:#eef1f5; font-weight:600; font-size:13px; }
  .badge { background:#e7eef6; color:var(--navy2); padding:2px 8px; font-size:12px; border:1px solid #c9d7e6; }
  .badge-abu { background:#f2f4f7; color:var(--abu); border-color:var(--garis); }
  .ok  { background:#ecf7f0; color:#18603a; border:1px solid #bfe0cd; border-left:4px solid var(--aksen); padding:11px 15px; margin-bottom:16px; }
  .err { background:#fef3f2; color:#912018; border:1px solid #f0c7c3; border-left:4px solid #d92d20; padding:11px 15px; margin-bottom:16px; }
  .err ul { margin:0; padding-left:18px; }
  .info { background:#fff8e6; color:#7a5a00; border:1px solid #f0dca0; border-left:4px solid #d9a400; padding:11px 15px; margin-bottom:16px; }

  footer.site { text-align:center; color:var(--abu); font-size:12.5px; padding:0 0 28px; }

  @media (max-width:900px) {
    .layout { flex-direction:column; }
    aside.side { width:100%; position:static; }
    .topbar .wrap span:last-child { display:none; }
    nav.menu a { padding:0 11px; font-size:13px; }
  }
</style>
</head>
<body>

<div class="topbar">
  <div class="wrap">
    <span>Bagian Pegawai &middot; Sistem Informasi BPJS Kesehatan</span>
    <span>Jl. Imam Bonjol No. 345, Padang</span>
  </div>
</div>

<header class="site">
  <div class="wrap">
    <a class="brand" href="{{ route('dashboard') }}">
      <span class="logo">ABC</span>
      <span class="brand-text"><strong>PT. ABC</strong><small>Cabang Padang</small></span>
    </a>
    <nav class="menu">
      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'aktif' : '' }}">Beranda</a>
      <a href="{{ route('pegawai.index') }}" class="{{ request()->routeIs('pegawai.*') ? 'aktif' : '' }}">Data Pegawai</a>
      <a href="{{ route('keluarga.index') }}" class="{{ request()->routeIs('keluarga.*') ? 'aktif' : '' }}">Data Keluarga</a>
      <a href="{{ route('aturan.index') }}" class="{{ request()->routeIs('aturan.*') ? 'aktif' : '' }}">Aturan Kelas</a>
    </nav>
  </div>
</header>

<div class="layout">
  @hasSection('sidebar')
    <aside class="side">@yield('sidebar')</aside>
  @endif
  <main>
    @if(session('ok'))  <div class="ok">{{ session('ok') }}</div> @endif
    @if($errors->any())
      <div class="err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
  </main>
</div>

<footer class="site">&copy; {{ now()->year }} PT. ABC Cabang Padang &middot; Bagian Pegawai</footer>
</body>
</html>