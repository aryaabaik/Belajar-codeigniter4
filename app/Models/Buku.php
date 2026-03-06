<?php

namespace App\Models;

use CodeIgniter\Model;

class Buku extends Model
{
    protected $table = 'buku'; // pastikan sesuai nama tabel di database
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'kategori_id',
        'kode_buku',
        'judul',
        'sampul',
        'deskripsi',
        'pengarang',
        'tahun_terbit',
        'stok'
    ];

    // Timestamp otomatis
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // ===============================
    // 🔥 RELASI ONE TO ONE (User)
    // ===============================

    public function getBukuWithKategori()
    {
        return $this->select('buku.*, kategori.nama_kategori')
                    ->join('kategori', 'kategori.id = buku.kategori_id')
                    ->findAll();
    }

    public function getByIdWithKategori($id)
    {
        return $this->select('buku.*, kategori.nama_kategori')
                    ->join('kategori', 'kategori.id = buku.kategori_id')
                    ->where('buku.id', $id)
                    ->first();
    }
}