<?php

namespace App\Models;

use CodeIgniter\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['anggota_id', 'tanggal_pinjam', 'tanggal_kembali', 'status'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';


    public function getActivePeminjaman()
    {
        return $this->select('peminjaman.*, anggota.name as anggota, anggota.nis')
                    ->join('anggota', 'anggota.id = peminjaman.anggota_id')
                    ->where('status', 'dipinjam')
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function getAllPeminjaman()
    {
        return $this->select('peminjaman.*, anggota.name as anggota, anggota.nis')
                    ->join('anggota', 'anggota.id = peminjaman.anggota_id')
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function getPeminjamanById($id)
    {
        return $this->select('peminjaman.*, anggota.name as anggota, anggota.nis')
                    ->join('anggota', 'anggota.id = peminjaman.anggota_id')
                    ->where('peminjaman.id', $id)
                    ->first();
    }
}