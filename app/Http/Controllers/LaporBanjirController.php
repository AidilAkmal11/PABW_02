<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LaporBanjirController extends Controller
{
    public function form()
    {
        return view('lapor-banjir.form');
    }

    public function proses(Request $request)
    {
        $validated = $request->validate([
            'nama_pelapor' => ['required', 'string', 'max:100'],
            'lokasi' => ['required', 'string', 'max:150'],
            'tinggi_genangan' => ['required', 'numeric', 'min:0', 'max:300'],
        ], [
            'nama_pelapor.required' => 'Nama pelapor wajib diisi.',
            'lokasi.required' => 'Lokasi kejadian wajib diisi.',
            'tinggi_genangan.required' => 'Tinggi genangan wajib diisi.',
            'tinggi_genangan.numeric' => 'Tinggi genangan harus berupa angka.',
        ]);

        $tinggi = (float) $validated['tinggi_genangan'];

        if ($tinggi < 20) {
            $status = 'Awas';
            $pesan = 'Genangan masih rendah. Tetap berhati-hati saat melintas.';
        } elseif ($tinggi < 50) {
            $status = 'Siaga';
            $pesan = 'Genangan masuk kategori siaga. Hindari area terdampak.';
        } else {
            $status = 'Darurat';
            $pesan = 'Genangan berbahaya. Segera hubungi pihak berwenang dan evakuasi jika perlu.';
        }

        return view('lapor-banjir.konfirmasi', [
            'namaPelapor' => $validated['nama_pelapor'],
            'lokasi' => $validated['lokasi'],
            'tinggiGenangan' => $tinggi,
            'status' => $status,
            'pesan' => $pesan,
        ]);
    }
}
