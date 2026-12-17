@extends('lapor-banjir.layout')
@section('title', 'Beranda')
@section('content')
<div class="container">
    <section class="card hero">
        <div>
            <h1>Sistem Pelaporan Banjir Kabupaten Bandung</h1>
            <p>Laporkan kejadian banjir secara cepat agar informasi dapat ditindaklanjuti dengan tepat.</p>
            <a class="btn btn-accent" href="{{ route('lapor.form') }}">Buat Laporan</a>
        </div>
        <div class="feature">
            <h3>Informasi penting</h3>
            <p><strong>Darurat:</strong> hubungi nomor darurat setempat.</p>
            <p>Laporan pada prototipe ini diproses sementara tanpa disimpan ke database.</p>
        </div>
    </section>
</div>
@endsection
