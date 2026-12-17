@extends('lapor-banjir.layout')
@section('title', 'Konfirmasi Laporan')
@section('content')
<div class="container">
    <div class="card">
        <h1>Laporan Berhasil Diproses</h1>
        <div class="grid">
            <div class="feature"><strong>Nama Pelapor</strong><p>{{ $namaPelapor }}</p></div>
            <div class="feature"><strong>Lokasi Kejadian</strong><p>{{ $lokasi }}</p></div>
            <div class="feature"><strong>Tinggi Genangan</strong><p>{{ $tinggiGenangan }} cm</p></div>
        </div>
        <div class="status">
            <h2>Status: {{ $status }}</h2>
            <p>{{ $pesan }}</p>
        </div>
        <p><a class="btn" href="{{ route('lapor.form') }}">Kirim Laporan Baru</a></p>
    </div>
</div>
@endsection
