<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPeminjaman extends Model
{
    protected $table = 'detail_peminjaman';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['peminjaman_id', 'buku_id'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getDetailByPeminjaman($peminjaman_id)
    {
        return $this->select('detail_peminjaman.*, buku.judul, buku.kode_buku')
                    ->join('buku', 'buku.id = detail_peminjaman.buku_id')
                    ->where('peminjaman_id', $peminjaman_id)
                    ->findAll();
    }
}