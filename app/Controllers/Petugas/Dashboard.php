<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Denda;

class Dashboard extends BaseController
{
    public function index()
    {
        $bukuModel = new Buku();
        $anggotaModel = new Anggota();
        $peminjamanModel = new Peminjaman();
        $dendaModel = new Denda();

        // Hitung total peminjaman aktif
        $peminjamanAktif = $peminjamanModel->where('status', 'dipinjam')->countAllResults();

        // Hitung pengajuan baru dari anggota
        $pengajuanBaru = $peminjamanModel->where('status', 'diajukan')->countAllResults();

        // Hitung pengembalian yang perlu divalidasi
        $pengembalianBaru = $peminjamanModel->where('status', 'diajukan_kembali')->countAllResults();

        // Hitung denda yang belum lunas
        $dendaPending = $dendaModel->where('status_bayar', 'belum_lunas')->countAllResults();
        
        // Peminjaman jatuh tempo atau terlambat
        $jatuhTempo = $peminjamanModel->where('status', 'dipinjam')
            ->where('tanggal_kembali <=', date('Y-m-d'))
            ->countAllResults();

        // Anggota mendaftar hari ini
        $anggotaBaru = $anggotaModel->where('DATE(created_at)', date('Y-m-d'))->countAllResults();

        // Riwayat peminjaman per hari ini
        $peminjamanHariIni = $peminjamanModel->select('peminjaman.*, anggota.name')
            ->join('anggota', 'anggota.id = peminjaman.anggota_id', 'left')
            ->where('DATE(peminjaman.updated_at)', date('Y-m-d'))
            ->orderBy('peminjaman.updated_at', 'DESC')
            ->limit(5)
            ->findAll();

        $data = [
            'title' => 'Dashboard Petugas',
            'total_buku' => count($bukuModel->findAll()),
            'total_anggota' => count($anggotaModel->findAll()),
            'peminjaman_aktif' => $peminjamanAktif,
            'pengajuan_baru' => $pengajuanBaru,
            'pengembalian_baru' => $pengembalianBaru,
            'denda_pending' => $dendaPending,
            'jatuh_tempo' => $jatuhTempo,
            'anggota_baru' => $anggotaBaru,
            'peminjaman_hari_ini' => $peminjamanHariIni
        ];
        
        return view('dashboard/petugas', $data);
    }
}
