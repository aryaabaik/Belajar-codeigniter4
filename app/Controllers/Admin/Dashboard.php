<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Anggota;

class Dashboard extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $bukuModel = new Buku();
        $peminjamanModel = new Peminjaman();
        $anggotaModel = new Anggota();
        $dendaModel = new \App\Models\Denda();

        // Hitung total pendapatan denda
        $totalDenda = $dendaModel->selectSum('jumlah_denda')->where('status_bayar', 'lunas')->first();
        $pendapatan = $totalDenda ? $totalDenda['jumlah_denda'] : 0;

        // Ambil peminjaman terbaru
        $recentPeminjaman = $peminjamanModel->select('peminjaman.*, anggota.name as anggota')
            ->join('anggota', 'anggota.id = peminjaman.anggota_id', 'left')
            ->orderBy('peminjaman.created_at', 'DESC')
            ->limit(5)
            ->findAll();

        $data = [
            'title' => 'Admin Dashboard',
            'countUsers' => $userModel->countAllResults(),
            'countBooks' => $bukuModel->countAllResults(),
            'countLending' => $peminjamanModel->where('status', 'dipinjam')->countAllResults(),
            'countAnggota' => $anggotaModel->countAllResults(),
            'pendapatanDenda' => $pendapatan,
            'recentPeminjaman' => $recentPeminjaman,
        ];

        return view('dashboard/admin', $data);
    }
}
