@extends('lapor-banjir.layout')
@section('title', 'Form Laporan')
@section('content')
<div class="container">
    <div class="card">
        <h1>Form Pelaporan Banjir</h1>
        <p>Isi data kejadian dengan benar.</p>
        <form action="{{ route('lapor.proses') }}" method="POST" id="laporanForm">
            @csrf
            <label for="nama_pelapor">Nama Pelapor</label>
            <input id="nama_pelapor" name="nama_pelapor" type="text" value="{{ old('nama_pelapor') }}" required maxlength="100" placeholder="Contoh: Ahmad">
            @error('nama_pelapor') <div class="error">{{ $message }}</div> @enderror

            <label for="lokasi">Lokasi Kejadian (Kecamatan/Desa)</label>
            <input id="lokasi" name="lokasi" type="text" value="{{ old('lokasi') }}" required maxlength="150" placeholder="Contoh: Kecamatan Baleendah, Desa Malakasari">
            @error('lokasi') <div class="error">{{ $message }}</div> @enderror

            <label for="tinggi_genangan">Tinggi Genangan (cm)</label>
            <input id="tinggi_genangan" name="tinggi_genangan" type="number" value="{{ old('tinggi_genangan') }}" required min="0" max="300" step="1" oninput="updateKondisi(this.value)">
            @error('tinggi_genangan') <div class="error">{{ $message }}</div> @enderror
            <p id="prediksi">Masukkan tinggi genangan untuk melihat prediksi status.</p>

            <button class="btn" type="submit">Kirim Laporan</button>
        </form>
    </div>
</div>
<script>
function updateKondisi(nilai) {
    const tinggi = Number(nilai);
    const output = document.getElementById('prediksi');
    if (!nilai) output.textContent = 'Masukkan tinggi genangan untuk melihat prediksi status.';
    else if (tinggi < 20) output.textContent = 'Prediksi status: Awas';
    else if (tinggi < 50) output.textContent = 'Prediksi status: Siaga';
    else output.textContent = 'Prediksi status: Darurat';
}
</script>
@endsection
