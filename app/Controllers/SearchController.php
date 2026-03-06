<?php

namespace App\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\UserModel;
use App\Models\Peminjaman;

class SearchController extends BaseController
{
    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        if (!$keyword) {
            return redirect()->back();
        }

        $results = [];

        // 1. Search Books (Common for everyone)
        $bukuModel = new Buku();
        $results['buku'] = $bukuModel->select('buku.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
            ->groupStart()
                ->like('buku.judul', $keyword)
                ->orLike('buku.pengarang', $keyword)
                ->orLike('buku.kode_buku', $keyword)
            ->groupEnd()
            ->limit(5)
            ->findAll();

        // Admin/Petugas Only Sections
        if (in_groups(['admin', 'petugas'])) {
            // 2. Search Accounts (Users Table)
            $userModel = new UserModel();
            $results['users'] = $userModel->select('users.*')
                ->groupStart()
                    ->like('username', $keyword)
                    ->orLike('email', $keyword)
                ->groupEnd()
                ->limit(5)
                ->findAll();

            // 3. Search Member/Anggota
            $anggotaModel = new Anggota();
            $results['anggota'] = $anggotaModel->select('anggota.*, users.email')
                ->join('users', 'users.id = anggota.user_id')
                ->groupStart()
                    ->like('anggota.name', $keyword)
                    ->orLike('anggota.nis', $keyword)
                ->groupEnd()
                ->limit(5)
                ->findAll();

            // 4. Search Peminjaman (Transactions)
            $peminjamanModel = new Peminjaman();
            $results['peminjaman'] = $peminjamanModel->select('peminjaman.*, anggota.name as anggota_name')
                ->join('anggota', 'anggota.id = peminjaman.anggota_id')
                ->groupStart()
                    ->like('peminjaman.id', $keyword)
                    ->orLike('anggota.name', $keyword)
                ->groupEnd()
                ->limit(5)
                ->findAll();

            // 5. Search Denda (Fines)
            $dendaModel = new \App\Models\Denda();
            $results['denda'] = $dendaModel->select('denda.*, anggota.name as anggota')
                ->join('peminjaman', 'peminjaman.id = denda.peminjaman_id')
                ->join('anggota', 'anggota.id = peminjaman.anggota_id')
                ->groupStart()
                    ->like('anggota.name', $keyword)
                    ->orLike('denda.id', $keyword)
                    ->orLike('denda.keterangan', $keyword)
                ->groupEnd()
                ->limit(5)
                ->findAll();
        }

        $data = [
            'title' => 'Search Results',
            'keyword' => $keyword,
            'results' => $results,
        ];

        return view('search/index', $data);
    }
}
