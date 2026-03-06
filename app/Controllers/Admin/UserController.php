<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use Myth\Auth\Entities\User;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen User',
            // Ambil semua data user, urutkan berdasarkan yang terbaru
            'users' => $this->userModel->orderBy('created_at', 'DESC')->findAll(),
        ];
        return view('admin/users/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah User Baru',
        ];
        return view('admin/users/create', $data);
    }

    public function store()
    {
        $rules = [
            'email'    => 'required|valid_email|is_unique[users.email]',
            'username' => 'required|alpha_numeric_punct|min_length[3]|is_unique[users.username]',
            'password' => 'required|min_length[8]',
            'role'     => 'required|in_list[admin,petugas,anggota]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Entity akan otomatis ngehash password jika ada method setPassword
        $user = new User();
        $user->fill([
            'email'    => $this->request->getPost('email'),
            'username' => $this->request->getPost('username'),
            'password' => $this->request->getPost('password'),
            'role'     => $this->request->getPost('role'),
            'active'   => 1, // Otomatis aktif
        ]);

        $this->userModel->insert($user);

        return redirect()->to(site_url('admin/users'))->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to(site_url('admin/users'))->with('error', 'User tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Data User',
            'user'  => $user,
        ];
        return view('admin/users/edit', $data);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to(site_url('admin/users'))->with('error', 'User tidak ditemukan.');
        }

        $rules = [
            'email'    => "required|valid_email|is_unique[users.email,id,$id]",
            'username' => "required|alpha_numeric_punct|min_length[3]|is_unique[users.username,id,$id]",
            'role'     => 'required|in_list[admin,petugas,anggota]',
            'active'   => 'required|in_list[0,1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'email'    => $this->request->getPost('email'),
            'username' => $this->request->getPost('username'),
            'role'     => $this->request->getPost('role'),
            'active'   => (int) $this->request->getPost('active'),
        ];

        $this->userModel->update($id, $data);

        return redirect()->to(site_url('admin/users'))->with('success', 'Data User berhasil diperbarui.');
    }

    public function reset_password($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to(site_url('admin/users'))->with('error', 'User tidak ditemukan.');
        }

        $rules = [
            'new_password' => 'required|min_length[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'Password reset gagal. Password minimal 8 karakter.');
        }

        // Pakai Entity untuk hashing
        $userEntity = new User();
        $userEntity->password = $this->request->getPost('new_password');
        
        // Simpan hanya password_hash
        $this->userModel->update($id, ['password_hash' => $userEntity->password_hash]);

        return redirect()->to(site_url('admin/users'))->with('success', 'Password User berhasil direset.');
    }

    public function delete($id)
    {
        if ($id == user()->id) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Anda tidak bisa menghapus diri sendiri!');
        }

        $this->userModel->delete($id);
        return redirect()->to(site_url('admin/users'))->with('success', 'User berhasil dihapus.');
    }
}
