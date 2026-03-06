<?php

namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Anggota;
use CodeIgniter\I18n\Time;

class Katalog extends BaseController
{
    protected $bukuModel;
    protected $kategoriModel;
    protected $peminjamanModel;
    protected $anggotaModel;

    public function __construct()
    {
        $this->bukuModel = new Buku();
        $this->kategoriModel = new Kategori();
        $this->peminjamanModel = new Peminjaman();
        $this->anggotaModel = new Anggota();
    }

    public function index()
    {
        $kategori_id = $this->request->getGet('kategori');
        $keyword = $this->request->getGet('keyword');

        $query = $this->bukuModel->select('buku.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = buku.kategori_id');

        if ($kategori_id) {
            $query->where('buku.kategori_id', $kategori_id);
        }

        if ($keyword) {
            $query->like('buku.judul', $keyword)
                  ->orLike('buku.pengarang', $keyword)
                  ->orLike('buku.kode_buku', $keyword);
        }

        $data = [
            'title' => 'Katalog Buku',
            'buku' => $query->findAll(),
            'kategori' => $this->kategoriModel->findAll(),
            'filter_kategori' => $kategori_id,
            'keyword' => $keyword
        ];

        return view('anggota/katalog/index', $data);
    }

    public function detail($id)
    {
        $buku = $this->bukuModel->getByIdWithKategori($id);

        if (!$buku) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Detail Buku: ' . $buku['judul'],
            'buku' => $buku
        ];

        return view('anggota/katalog/detail', $data);
    }

    public function pinjam($id)
    {
        $buku = $this->bukuModel->find($id);
        if (!$buku || $buku['stok'] <= 0) {
            return redirect()->back()->with('error', 'Buku tidak tersedia untuk dipinjam.');
        }

        $anggota = $this->anggotaModel->where('user_id', user_id())->first();
        if (!$anggota) {
            return redirect()->back()->with('error', 'Data anggota tidak ditemukan. Silakan hubungi petugas.');
        }

        // Cek apakah ada pinjaman yang belum dikembalikan (limit misal 3 buku)
        $activeLendings = $this->peminjamanModel->where('anggota_id', $anggota['id'])
            ->where('status', 'dipinjam')
            ->countAllResults();

        if ($activeLendings >= 3) {
            return redirect()->back()->with('error', 'Anda sudah mencapai batas maksimal peminjaman (3 buku).');
        }

        // Proses Diajukan (Request for Approval)
        $db = \Config\Database::connect();
        $db->transStart();

        $peminjamanData = [
            'anggota_id' => $anggota['id'],
            'tanggal_pinjam' => date('Y-m-d'),
            'tanggal_kembali' => date('Y-m-d', strtotime('+7 days')),
            'status' => 'diajukan' // MENGAJUUKAN DULU
        ];
        $this->peminjamanModel->insert($peminjamanData);
        $peminjamanId = $this->peminjamanModel->insertID();

        $detailModel = new DetailPeminjaman();
        $detailModel->insert([
            'peminjaman_id' => $peminjamanId,
            'buku_id' => $id
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengajukan peminjaman.');
        }

        return redirect()->to('/anggota/riwayat')->with('success', 'Peminjaman berhasil diajukan! Harap tunggu konfirmasi dari petugas.');
    }
}
