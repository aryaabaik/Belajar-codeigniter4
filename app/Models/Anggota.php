<?php

namespace App\Models;

use CodeIgniter\Model;

class Anggota extends Model
{
    protected $table = 'anggota'; // pastikan sesuai nama tabel di database
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'user_id',
        'nis',
        'name',
        'kelas',
        'alamat',
        'no_hp'
    ];

    // Timestamp otomatis
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // ===============================
    // 🔥 RELASI ONE TO ONE (User)
    // ===============================

    public function getAnggotaWithUser()
    {
        return $this->select('anggota.*, users.username, users.email, users.role, users.foto')
                    ->join('users', 'users.id = anggota.user_id')
                    ->findAll();
    }

    public function getByIdWithUser($id)
    {
        return $this->select('anggota.*, users.username, users.email, users.role, users.foto')
                    ->join('users', 'users.id = anggota.user_id')
                    ->where('anggota.id', $id)
                    ->first();
    }
}