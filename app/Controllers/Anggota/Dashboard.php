<?php

namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Models\Peminjaman;
use App\Models\Buku;

class Dashboard extends BaseController
{
    public function index()
    {
        $peminjamanModel = new Peminjaman();
        $bukuModel = new Buku();
        $anggotaModel = new \App\Models\Anggota();
        $anggota = $anggotaModel->where('user_id', user_id())->first();
        
        $myLendings = [];
        $totalDenda = 0;
        $aktifCount = 0;
        $selesaiCount = 0;
        
        $bukuRekomendasi = $bukuModel->orderBy('created_at', 'DESC')->limit(4)->findAll();

        if ($anggota) {
            $myLendings = $peminjamanModel->select('peminjaman.*, buku.judul')
                                           ->join('detail_peminjaman', 'detail_peminjaman.peminjaman_id = peminjaman.id')
                                           ->join('buku', 'buku.id = detail_peminjaman.buku_id')
                                           ->where('peminjaman.anggota_id', $anggota['id'])
                                           ->orderBy('tanggal_pinjam', 'DESC')
                                           ->limit(5)
                                           ->get()->getResult();
            
            $aktifCount = $peminjamanModel->where('anggota_id', $anggota['id'])->whereIn('status', ['dipinjam', 'diajukan_kembali'])->countAllResults();
            $selesaiCount = $peminjamanModel->where('anggota_id', $anggota['id'])->where('status', 'dikembalikan')->countAllResults();

            $dendaModel = new \App\Models\Denda();
            $dendas = $dendaModel->getByAnggotaId($anggota['id']);
            foreach($dendas as $d) {
                if($d['status_bayar'] != 'lunas') $totalDenda += $d['jumlah_denda'];
            }
        }

        $data = [
            'title' => 'Member Dashboard',
            'myLendings' => $myLendings,
            'totalDenda' => $totalDenda,
            'aktifCount' => $aktifCount,
            'selesaiCount' => $selesaiCount,
            'bukuRekomendasi' => $bukuRekomendasi
        ];

        return view('dashboard/anggota', $data);
    }
}
