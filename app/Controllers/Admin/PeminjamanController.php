<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Denda;
use CodeIgniter\I18n\Time;

class PeminjamanController extends BaseController
{
    protected $peminjamanModel;
    protected $detailModel;
    protected $anggotaModel;
    protected $bukuModel;
    protected $dendaModel;

    public function __construct()
    {
        $this->peminjamanModel = new Peminjaman();
        $this->detailModel = new DetailPeminjaman();
        $this->anggotaModel = new Anggota();
        $this->bukuModel = new Buku();
        $this->dendaModel = new Denda();
    }

    public function index()
    {
        $peminjamanList = $this->peminjamanModel
            ->select('peminjaman.*, anggota.name, anggota.nis')
            ->join('anggota', 'anggota.id = peminjaman.anggota_id')
            ->whereIn('peminjaman.status', ['dipinjam', 'dikembalikan', 'diajukan_kembali'])
            ->orderBy('peminjaman.id', 'DESC')
            ->findAll();

        // Ambil semua laporan kerusakan (denda yang belum lunas) agar bisa ditampilkan di tabel
        $laporanKerusakanRaw = $this->dendaModel
            ->like('keterangan', 'Kerusakan Buku')
            ->where('status_bayar', 'belum_lunas')
            ->findAll();

        // Buat map: peminjaman_id => laporan_kerusakan
        $laporanMap = [];
        foreach ($laporanKerusakanRaw as $lk) {
            $laporanMap[$lk['peminjaman_id']] = $lk;
        }

        $data = [
            'title'       => 'Data Peminjaman Aktif',
            'peminjaman'  => $peminjamanList,
            'laporanMap'  => $laporanMap,
        ];
        
        return view('admin/peminjaman/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Peminjaman',
            'anggota' => $this->anggotaModel->findAll(),
            'buku' => $this->bukuModel->where('stok >', 0)->findAll()
        ];

        return view('admin/peminjaman/create', $data);
    }

    public function store()
    {
        // Validasi
        if (!$this->validate([
            'anggota_id' => 'required',
            'buku_id' => 'required',
            'tanggal_pinjam' => 'required',
            'tanggal_kembali' => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Gagal memproses. Pastikan semua data terisi dengan benar (termasuk minimal 1 buku yang dipilih).');
        }

        $anggotaId = $this->request->getPost('anggota_id');
        $bukuIds = $this->request->getPost('buku_id'); // array of IDs
        $tanggalPinjam = $this->request->getPost('tanggal_pinjam');
        $tanggalKembali = $this->request->getPost('tanggal_kembali');

        if(empty($bukuIds)) {
            return redirect()->back()->withInput()->with('error', 'Buku harus dipilih!');
        }

        // Cek kembali ketersediaan stok buku
        foreach($bukuIds as $bid) {
            $buku = $this->bukuModel->find($bid);
            if(!$buku || $buku['stok'] < 1) {
                return redirect()->back()->withInput()->with('error', 'Salah satu buku yang dipilih tidak tersedia (stok habis).');
            }
        }

        // Insert Peminjaman
        $this->peminjamanModel->insert([
            'anggota_id' => $anggotaId,
            'tanggal_pinjam' => $tanggalPinjam,
            'tanggal_kembali' => $tanggalKembali,
            'status' => 'dipinjam'
        ]);

        $peminjamanId = $this->peminjamanModel->insertID();

        // Insert Detail and Kurangi Stok
        foreach($bukuIds as $bid) {
            $this->detailModel->insert([
                'peminjaman_id' => $peminjamanId,
                'buku_id' => $bid
            ]);

            // Kurangi stok
            $buku = $this->bukuModel->find($bid);
            $this->bukuModel->update($bid, [
                'stok' => $buku['stok'] - 1
            ]);
        }

        return redirect()->to('/admin/peminjaman')->with('success', 'Peminjaman berhasil ditambahkan!');
    }

    public function detail($id)
    {
        $peminjaman = $this->peminjamanModel->select('peminjaman.*, anggota.name, anggota.nis')
                                            ->join('anggota', 'anggota.id = peminjaman.anggota_id')
                                            ->where('peminjaman.id', $id)
                                            ->first();

        if(!$peminjaman) {
            return redirect()->to('/admin/peminjaman')->with('error', 'Data tidak ditemukan!');
        }

        $detail = $this->detailModel->select('detail_peminjaman.*, buku.judul, buku.kode_buku')
                                    ->join('buku', 'buku.id = detail_peminjaman.buku_id')
                                    ->where('detail_peminjaman.peminjaman_id', $id)
                                    ->findAll();

        $data = [
            'title' => 'Detail Peminjaman',
            'peminjaman' => $peminjaman,
            'detail' => $detail
        ];

        return view('admin/peminjaman/detail', $data);
    }

    public function kembali($id)
    {
        $peminjaman = $this->peminjamanModel->select('peminjaman.*, anggota.name, anggota.nis')
                                            ->join('anggota', 'anggota.id = peminjaman.anggota_id')
                                            ->where('peminjaman.id', $id)
                                            ->first();
        if(!$peminjaman || $peminjaman['status'] == 'dikembalikan') {
            return redirect()->to('/admin/peminjaman')->with('error', 'Data tidak ditemukan atau sudah dikembalikan!');
        }

        $detail = $this->detailModel->select('detail_peminjaman.*, buku.judul, buku.kode_buku')
                                    ->join('buku', 'buku.id = detail_peminjaman.buku_id')
                                    ->where('detail_peminjaman.peminjaman_id', $id)
                                    ->findAll();

        // Hitung perkiraan denda
        $tglKembali = Time::parse($peminjaman['tanggal_kembali']);
        $sekarang = Time::now();
        $jumlahDenda = 0;
        
        if($sekarang->isAfter($tglKembali)) {
            $selisihHari = abs(floor(strtotime(date('Y-m-d')) - strtotime($peminjaman['tanggal_kembali'])) / (60*60*24));
            if ($selisihHari > 0) {
                $jumlahDenda = $selisihHari * 1000;
            }
        }

        // Cek apakah anggota sudah melaporkan kerusakan (denda otomatis)
        $laporanKerusakan = $this->dendaModel
            ->where('peminjaman_id', $id)
            ->where('status_bayar', 'belum_lunas')
            ->findAll();

        $data = [
            'title'            => 'Proses Pengembalian',
            'peminjaman'       => $peminjaman,
            'detail'           => $detail,
            'perkiraanDenda'   => $jumlahDenda,
            'laporanKerusakan' => $laporanKerusakan,
        ];

        return view('admin/peminjaman/kembali', $data);
    }

    public function proses_kembali($id)
    {
        $peminjaman = $this->peminjamanModel->find($id);
        
        if(!$peminjaman || $peminjaman['status'] == 'dikembalikan') {
            return redirect()->to('/admin/peminjaman')->with('error', 'Peminjaman sudah dikembalikan atau tidak ditemukan.');
        }

        $statusBuku = $this->request->getPost('status_buku'); // normal, hilang, rusak
        $keterangan = "";
        $dendaTambahan = 0;

        // Cek apakah SUDAH ada denda kerusakan dari laporan anggota
        $existingDendaRusak = $this->dendaModel
            ->where('peminjaman_id', $id)
            ->like('keterangan', 'Kerusakan Buku')
            ->first();

        if ($statusBuku == 'hilang') {
            $dendaTambahan = 50000;
            $keterangan = "Buku Hilang";
        } elseif ($statusBuku == 'rusak') {
            // HANYA tambah denda baru jika anggota BELUM lapor rusak sebelumnya
            if (!$existingDendaRusak) {
                $dendaTambahan = 20000;
                $keterangan = "Buku Rusak";
            }
        }

        // Update status peminjaman menjadi dikembalikan
        $this->peminjamanModel->update($id, ['status' => 'dikembalikan']);

        // Kembalikan Stok Buku (kecuali hilang)
        $detail = $this->detailModel->where('peminjaman_id', $id)->findAll();
        foreach($detail as $d) {
            if ($statusBuku != 'hilang') {
                $buku = $this->bukuModel->find($d['buku_id']);
                if($buku) {
                    $this->bukuModel->update($d['buku_id'], [
                        'stok' => $buku['stok'] + 1
                    ]);
                }
            }
        }

        // Hitung Denda Keterlambatan
        $tglKembali = Time::parse($peminjaman['tanggal_kembali']);
        $sekarang = Time::now();
        $jumlahDendaTelat = 0;
        
        if ($sekarang->isAfter($tglKembali)) {
            $selisihHari = abs(floor(strtotime(date('Y-m-d')) - strtotime($peminjaman['tanggal_kembali'])) / (60*60*24));
            if ($selisihHari > 0) {
                $jumlahDendaTelat = $selisihHari * 1000; // Rp. 1000 per hari
                if ($keterangan != "") $keterangan .= " & ";
                $keterangan .= "Keterlambatan " . (int)$selisihHari . " Hari";
            }
        }

        $totalDenda = $jumlahDendaTelat + $dendaTambahan;

        if ($totalDenda > 0) {
            $this->dendaModel->insert([
                'peminjaman_id' => $id,
                'jumlah_denda'  => $totalDenda,
                'status_bayar'  => 'belum_lunas',
                'keterangan'    => $keterangan
            ]);
            
            return redirect()->to('/admin/peminjaman')->with('warning', 'Buku dikembalikan. Total denda: Rp ' . number_format($totalDenda, 0, ',', '.') . ' (' . $keterangan . ')');
        }

        return redirect()->to('/admin/peminjaman')->with('success', 'Buku berhasil dikembalikan tanpa denda.');
    }
    public function pengajuan()
    {
        $data = [
            'title' => 'Pengajuan Peminjaman Baru',
            'pengajuan' => $this->peminjamanModel->select('peminjaman.*, anggota.name, anggota.nis, buku.judul, buku.kode_buku')
                                                 ->join('anggota', 'anggota.id = peminjaman.anggota_id')
                                                 ->join('detail_peminjaman', 'detail_peminjaman.peminjaman_id = peminjaman.id')
                                                 ->join('buku', 'buku.id = detail_peminjaman.buku_id')
                                                 ->where('peminjaman.status', 'diajukan')
                                                 ->orderBy('peminjaman.id', 'ASC')
                                                 ->findAll()
        ];
        return view('admin/peminjaman/pengajuan', $data);
    }

    public function setujui($id)
    {
        $peminjaman = $this->peminjamanModel->find($id);
        if (!$peminjaman || $peminjaman['status'] != 'diajukan') {
            return redirect()->back()->with('error', 'Data tidak ditemukan atau sudah diproses.');
        }

        $detail = $this->detailModel->where('peminjaman_id', $id)->first();
        $buku = $this->bukuModel->find($detail['buku_id']);

        if ($buku['stok'] <= 0) {
            return redirect()->back()->with('error', 'Stok buku habis, tidak dapat menyetujui peminjaman.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // ACC & Mulai Pinjam (Stok berkurang saat ACC)
        $this->peminjamanModel->update($id, [
            'status' => 'dipinjam',
            'tanggal_pinjam' => date('Y-m-d'), // Reset tgl pinjam ke hari H saat ACC
            'tanggal_kembali' => date('Y-m-d', strtotime('+7 days'))
        ]);

        $this->bukuModel->update($buku['id'], ['stok' => $buku['stok'] - 1]);

        $db->transComplete();

        return redirect()->to('/admin/peminjaman/pengajuan')->with('success', 'Peminjaman telah disetujui.');
    }

    public function tolak($id)
    {
        $this->peminjamanModel->update($id, ['status' => 'ditolak']);
        return redirect()->to('/admin/peminjaman/pengajuan')->with('success', 'Peminjaman telah ditolak.');
    }
}
