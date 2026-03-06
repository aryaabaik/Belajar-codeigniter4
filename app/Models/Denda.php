<?php

namespace App\Models;

use CodeIgniter\Model;

class Denda extends Model
{
    protected $table = 'denda'; // pastikan sesuai nama tabel di database
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'peminjaman_id',
        'jumlah_denda',
        'status_bayar',
        'keterangan'
    ];

    // Timestamp otomatis
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // ===============================
    // 🔥 RELASI ONE TO ONE (User)
    // ===============================

    public function getDendaWithPeminjaman()
    {
        return $this->select('denda.*, anggota.name as anggota, anggota.no_hp, buku.judul as judul')
                    ->join('peminjaman', 'peminjaman.id = denda.peminjaman_id')
                    ->join('anggota', 'anggota.id = peminjaman.anggota_id', 'left')
                    ->join('detail_peminjaman', 'detail_peminjaman.peminjaman_id = peminjaman.id', 'left')
                    ->join('buku', 'buku.id = detail_peminjaman.buku_id', 'left')
                    ->findAll();
    }

    public function getByIdWithPeminjaman($id)
    {
        return $this->select('denda.*, anggota.name as anggota, anggota.no_hp, buku.judul as judul')
                    ->join('peminjaman', 'peminjaman.id = denda.peminjaman_id')
                    ->join('anggota', 'anggota.id = peminjaman.anggota_id', 'left')
                    ->join('detail_peminjaman', 'detail_peminjaman.peminjaman_id = peminjaman.id', 'left')
                    ->join('buku', 'buku.id = detail_peminjaman.buku_id', 'left')
                    ->where('denda.id', $id)
                    ->first();
    }

    public function getByAnggotaId($anggota_id)
    {
        return $this->select('denda.*, buku.judul as judul')
                    ->join('peminjaman', 'peminjaman.id = denda.peminjaman_id')
                    ->join('detail_peminjaman', 'detail_peminjaman.peminjaman_id = peminjaman.id', 'left')
                    ->join('buku', 'buku.id = detail_peminjaman.buku_id', 'left')
                    ->where('peminjaman.anggota_id', $anggota_id)
                    ->orderBy('denda.id', 'DESC')
                    ->findAll();
    }
}