<?php

namespace App\Models;

use CodeIgniter\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'nama_kategori'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getWithCount()
    {
        return $this->select('kategori.*, COUNT(buku.id) as total_buku')
                    ->join('buku', 'buku.kategori_id = kategori.id', 'left')
                    ->groupBy('kategori.id')
                    ->findAll();
    }
}