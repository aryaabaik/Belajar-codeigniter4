<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Peminjaman;

class LaporanController extends BaseController
{
    public function index()
    {
        $peminjamanModel = new Peminjaman();

        // Ambil semua data histori laporan peminjaman lengkap (Termasuk detail buku dan user)
        $laporan = $peminjamanModel->select('peminjaman.*, anggota.name as anggota, group_concat(buku.judul separator ", ") as buku_pinjam')
            ->join('anggota', 'anggota.id = peminjaman.anggota_id', 'left')
            ->join('detail_peminjaman', 'detail_peminjaman.peminjaman_id = peminjaman.id', 'left')
            ->join('buku', 'buku.id = detail_peminjaman.buku_id', 'left')
            ->groupBy('peminjaman.id')
            ->orderBy('peminjaman.created_at', 'DESC')
            ->paginate(5, 'laporan');

        $data = [
            'title'   => 'Laporan Transaksi Perpustakaan',
            'laporan' => $laporan,
             'pager'   => $peminjamanModel->pager, // Pastikan model menggunakan pagination
        ];


        return view('admin/laporan/index', $data);
    }
}
