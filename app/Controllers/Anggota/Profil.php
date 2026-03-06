<?php

namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Models\Anggota;
use App\Models\UserModel;

class Profil extends BaseController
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
        $user = user();
        $anggota = $this->anggotaModel->where('user_id', $user->id)->first();

        // Jika data anggota belum ada, petugas admin atau petugas yang harus menginsert awalnya.
        // Di sini kita izinkan anggota update datanya sendiri jika data anggota-nya sudah ada.
        
        $data = [
            'title' => 'Profil Saya',
            'user' => $user,
            'anggota' => $anggota
        ];

        return view('anggota/profil/index', $data);
    }

    public function update()
    {
        $userId = user_id();

        // Update User (Email Only / Username / Foto)
        $rules = [
            'email' => "required|valid_email|is_unique[users.email,id,$userId]",
            'name' => 'required|min_length[3]',
            'kelas' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ];

        $fileFoto = $this->request->getFile('foto');
        if ($fileFoto && $fileFoto->getError() !== 4) {
            $rules['foto'] = 'max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = $this->userModel->find($userId);
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $user->foto; // default from current DB
        
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('img/profil', $namaFoto);

            // hapus file lama jika ada dan bukan default
            if ($user->foto != 'default.png' && file_exists('img/profil/' . $user->foto)) {
                unlink('img/profil/' . $user->foto);
            }
        }

        $this->userModel->update($userId, [
            'email' => $this->request->getPost('email'),
            'foto' => $namaFoto
        ]);

        $this->anggotaModel->where('user_id', $userId)->set([
            'name' => $this->request->getPost('name'),
            'kelas' => $this->request->getPost('kelas'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp'),
        ])->update();

        return redirect()->to('/anggota/profil')->with('success', 'Profil berhasil diupdate.');
    }
}
