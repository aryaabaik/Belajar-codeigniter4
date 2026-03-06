<?php

namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Anggota;
use App\Models\Denda;

class Riwayat extends BaseController
{
    protected $peminjamanModel;
    protected $anggotaModel;
    protected $dendaModel;

    public function __construct()
    {
        $this->peminjamanModel = new Peminjaman();
        $this->anggotaModel    = new Anggota();
        $this->dendaModel      = new Denda();
    }

    public function index()
    {
        $anggota = $this->anggotaModel->where('user_id', user_id())->first();

        if (!$anggota) {
            return redirect()->to('/anggota')->with('error', 'Silakan lengkapi profil Anda atau hubungi admin agar bisa meminjam.');
        }

        $riwayat = $this->peminjamanModel->select('peminjaman.*, buku.judul, buku.kode_buku')
            ->join('detail_peminjaman', 'detail_peminjaman.peminjaman_id = peminjaman.id')
            ->join('buku', 'buku.id = detail_peminjaman.buku_id')
            ->where('peminjaman.anggota_id', $anggota['id'])
            ->orderBy('peminjaman.created_at', 'DESC')
            ->findAll();

        $data = [
            'title'   => 'Riwayat Peminjaman',
            'riwayat' => $riwayat
        ];

        return view('anggota/riwayat/index', $data);
    }

    public function ajukan_kembali($id)
    {
        $anggota = $this->anggotaModel->where('user_id', user_id())->first();
        $peminjaman = $this->peminjamanModel
            ->where('id', $id)
            ->where('anggota_id', $anggota['id'])
            ->first();

        if (!$peminjaman || $peminjaman['status'] != 'dipinjam') {
            return redirect()->back()->with('error', 'Buku tidak dapat dikembalikan atau data tidak ditemukan.');
        }

        $kondisi  = $this->request->getPost('kondisi') ?? 'baik';
        $deskripsi = $this->request->getPost('deskripsi_kerusakan') ?? '';
        $nominalDenda = (int) $this->request->getPost('nominal_denda') ?? 0;

        // Update status peminjaman
        $this->peminjamanModel->update($id, ['status' => 'diajukan_kembali']);

        // Jika dilaporkan rusak, buat tagihan denda otomatis
        if ($kondisi === 'rusak' && $nominalDenda > 0) {
            $this->dendaModel->insert([
                'peminjaman_id' => $id,
                'jumlah_denda'  => $nominalDenda,
                'status_bayar'  => 'belum_lunas',
                'keterangan'    => 'Kerusakan Buku: ' . ($deskripsi ?: 'Tidak ada keterangan detail'),
            ]);

            return redirect()->back()->with('success', 'Pengembalian diajukan. ⚠️ Karena Anda melaporkan kerusakan, tagihan denda sebesar Rp ' . number_format($nominalDenda, 0, ',', '.') . ' telah otomatis dibuat. Silakan segera lunasi.');
        }

        return redirect()->back()->with('success', 'Berhasil mengajukan pengembalian. Silakan serahkan buku ke petugas untuk dicek kondisinya.');
    }
}
