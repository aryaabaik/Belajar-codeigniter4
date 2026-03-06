<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Anggota;
use App\Models\UserModel;

class AnggotaController extends BaseController
{
    protected $anggotaModel;
    protected $userModel;

    public function __construct()
    {
        $this->anggotaModel = new Anggota();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Anggota',
            'anggota' => $this->anggotaModel->getAnggotaWithUser(),
        ];
        return view('admin/anggota/index', $data);
    }

    public function create()
    {
        // Cari user yang rolenya 'anggota' tapi belum ada di tabel anggota
        $existingAnggotaUserIds = array_column($this->anggotaModel->findColumn('user_id') ?? [], 'user_id');
        $existingAnggotaUserIds = $existingAnggotaUserIds ?: [0]; // fallback jika kosong

        $availableUsers = $this->userModel
            ->where('role', 'anggota')
            ->whereNotIn('id', $existingAnggotaUserIds)
            ->findAll();

        $data = [
            'title' => 'Tambah Data Anggota',
            'users' => $availableUsers,
        ];

        return view('admin/anggota/create', $data);
    }

    public function store()
    {
        $rules = [
            'user_id' => 'required',
            'nis'     => 'required|is_unique[anggota.nis]',
            'name'    => 'required|min_length[3]',
            'kelas'   => 'required',
            'alamat'  => 'required',
            'no_hp'   => 'required|is_unique[anggota.no_hp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->anggotaModel->insert([
            'user_id' => $this->request->getPost('user_id'),
            'nis'     => $this->request->getPost('nis'),
            'name'    => $this->request->getPost('name'),
            'kelas'   => $this->request->getPost('kelas'),
            'alamat'  => $this->request->getPost('alamat'),
            'no_hp'   => $this->request->getPost('no_hp'),
        ]);

        return redirect()->to(site_url('admin/anggota'))->with('success', 'Data Anggota berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $anggota = $this->anggotaModel->getByIdWithUser($id);
        if (!$anggota) {
            return redirect()->to(site_url('admin/anggota'))->with('error', 'Data Anggota tidak ditemukan.');
        }

        $data = [
            'title'   => 'Edit Data Anggota',
            'anggota' => $anggota,
        ];
        return view('admin/anggota/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nis'    => "required|is_unique[anggota.nis,id,$id]",
            'name'   => 'required|min_length[3]',
            'kelas'  => 'required',
            'alamat' => 'required',
            'no_hp'  => "required|is_unique[anggota.no_hp,id,$id]",
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->anggotaModel->update($id, [
            'nis'    => $this->request->getPost('nis'),
            'name'   => $this->request->getPost('name'),
            'kelas'  => $this->request->getPost('kelas'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp'  => $this->request->getPost('no_hp'),
        ]);

        return redirect()->to(site_url('admin/anggota'))->with('success', 'Data Anggota berhasil diupdate.');
    }

    public function delete($id)
    {
        $this->anggotaModel->delete($id);
        return redirect()->to(site_url('admin/anggota'))->with('success', 'Data Anggota berhasil dihapus.');
    }

    public function rekap($id)
    {
        $anggota = $this->anggotaModel->getByIdWithUser($id);
        if (!$anggota) {
            return redirect()->to(site_url('admin/anggota'))->with('error', 'Data Anggota tidak ditemukan.');
        }

        $peminjamanModel = new \App\Models\Peminjaman();
        $dendaModel = new \App\Models\Denda();

        // Cari semua peminjaman milik anggota
        $peminjaman = $peminjamanModel->select('peminjaman.*, anggota.name, anggota.nis')
            ->join('anggota', 'anggota.id = peminjaman.anggota_id')
            ->where('anggota.id', $id)
            ->orderBy('peminjaman.id', 'DESC')
            ->findAll();

        // Cari semua denda anggota
        $denda = $dendaModel->getByAnggotaId($id);

        $data = [
            'title'      => 'Rekap Data Anggota',
            'anggota'    => $anggota,
            'peminjaman' => $peminjaman,
            'denda'      => $denda,
        ];

        return view('admin/anggota/rekap', $data);
    }
}
