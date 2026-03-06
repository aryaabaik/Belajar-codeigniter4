<?php

namespace App\Controllers;

class User extends BaseController
{
    protected $db, $builder;

    public function __construct()
    {
        $this->db      = \Config\Database::connect();
        $this->builder = $this->db->table('users');
    }

    public function index(): string
    {
        $data = [
            'title' => 'My Profile',
        ];

        $this->builder->select('id, username, email, role, foto');
        $this->builder->where('id', user_id());
        $query = $this->builder->get();

        $data['user'] = $query->getRow();

        return view('user/index', $data);
    }

    public function update()
    {
        $id = user_id();
        $this->builder->where('id', $id);
        $user = $this->builder->get()->getRow();

        $fileFoto = $this->request->getFile('foto');

        // Rule for photo upload
        $rules = [
            'foto' => 'max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', $this->validator->getError('foto'));
        }

        if ($fileFoto->getError() == 4) {
            $namaFoto = $user->foto;
        } else {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('img/profil', $namaFoto);

            // hapus file lama jika bukan default
            if ($user->foto != 'default.png') {
                if (file_exists('img/profil/' . $user->foto)) {
                    unlink('img/profil/' . $user->foto);
                }
            }
        }

        $this->builder->where('id', $id);
        $this->builder->update(['foto' => $namaFoto]);

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui.');
    }
}
