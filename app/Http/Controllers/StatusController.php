<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class StatusController extends Controller
{
    public function index()
    {
        // Status layanan. Ubah nilainya secara manual jika perlu:
        // 'normal' | 'pemeliharaan' | 'gangguan'
        $layanan = [
            ['nama' => 'Chat dengan Dokter', 'deskripsi' => 'Konsultasi online dengan dokter', 'status' => 'normal'],
            ['nama' => 'Jadwal Janji Temu',  'deskripsi' => 'Membuat dan mengatur janji temu', 'status' => 'normal'],
            ['nama' => 'Apotek Mediva',      'deskripsi' => 'Melihat dan membeli obat',        'status' => 'normal'],
            ['nama' => 'Login dan Akun',     'deskripsi' => 'Masuk dan daftar akun',           'status' => 'normal'],
        ];

        // Status database dicek otomatis
        try {
            DB::connection()->getPdo();
            $dbStatus = 'normal';
        } catch (\Throwable $e) {
            $dbStatus = 'gangguan';
        }

        $layanan[] = [
            'nama'      => 'Server dan Database',
            'deskripsi' => 'Penyimpanan data Mediva',
            'status'    => $dbStatus,
        ];

        // Status keseluruhan: ikut yang paling buruk
        $semua = array_column($layanan, 'status');
        if (in_array('gangguan', $semua)) {
            $umum = 'gangguan';
        } elseif (in_array('pemeliharaan', $semua)) {
            $umum = 'pemeliharaan';
        } else {
            $umum = 'normal';
        }

        $diperbarui = now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB';

        return view('status.index', compact('layanan', 'umum', 'diperbarui'));
    }
}