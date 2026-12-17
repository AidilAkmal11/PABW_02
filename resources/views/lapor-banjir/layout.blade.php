<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - LaporBanjir</title>
    <style>
        :root { --primary:#145da0; --dark:#0c2d48; --accent:#ffb703; --light:#eef7ff; --danger:#c1121f; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:"Segoe UI",Arial,sans-serif; background:var(--light); color:#1d3557; }
        .navbar { background:var(--dark); color:white; padding:14px 5%; display:flex; align-items:center; justify-content:space-between; }
        .brand { color:white; text-decoration:none; font-weight:800; font-size:20px; }
        .nav-links { display:flex; gap:18px; }
        .nav-links a { color:white; text-decoration:none; font-weight:600; }
        .nav-links a:hover { color:var(--accent); }
        main { min-height:calc(100vh - 150px); }
        .container { width:min(1000px,90%); margin:auto; padding:40px 0; }
        .card { background:white; border-radius:16px; padding:28px; box-shadow:0 10px 30px rgba(12,45,72,.10); }
        .hero { display:grid; grid-template-columns:1fr 1fr; gap:30px; align-items:center; }
        h1,h2,h3 { color:var(--dark); }
        .btn { display:inline-block; border:0; border-radius:8px; background:var(--primary); color:white; text-decoration:none; padding:12px 18px; font-weight:700; cursor:pointer; }
        .btn:hover { background:#0f4c81; }
        .btn-accent { background:var(--accent); color:var(--dark); }
        .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:16px; }
        .feature { border:1px solid #dcecf7; border-radius:12px; padding:18px; background:#fafcff; }
        label { display:block; margin:14px 0 6px; font-weight:700; }
        input, textarea, select { width:100%; border:1px solid #b9cfe0; border-radius:8px; padding:12px; font:inherit; }
        input:focus, textarea:focus { outline:3px solid rgba(20,93,160,.15); border-color:var(--primary); }
        .error { color:var(--danger); font-size:14px; margin:5px 0; }
        .status { border-left:5px solid var(--accent); background:#fff8dc; padding:16px; border-radius:8px; }
        footer { background:var(--dark); color:white; text-align:center; padding:18px; }
        @media (max-width:700px) { .navbar { align-items:flex-start; gap:12px; flex-direction:column; } .nav-links { flex-wrap:wrap; gap:10px 14px; } .hero { grid-template-columns:1fr; } }
    </style>
</head>
<body>
<nav class="navbar">
    <a class="brand" href="{{ route('home') }}">LaporBanjir</a>
    <div class="nav-links">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('lapor.form') }}">Lapor</a>
        <a href="{{ route('panduan') }}">Panduan</a>
        <a href="{{ route('tentang') }}">Tentang</a>
        <a href="{{ route('kontak') }}">Kontak</a>
    </div>
</nav>
<main>@yield('content')</main>
<footer>BPBD Kabupaten Bandung - Prototipe LaporBanjir</footer>
</body>
</html>
