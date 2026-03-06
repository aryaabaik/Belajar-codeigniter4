<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Buku;

class BukuController extends BaseController
{   

    protected $bukuModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->bukuModel = new Buku();
        $this->kategoriModel = new \App\Models\Kategori();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $query = $this->bukuModel->select('buku.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = buku.kategori_id', 'left');

        if ($keyword) {
            $query->like('buku.judul', $keyword)
                  ->orLike('buku.pengarang', $keyword)
                  ->orLike('buku.kode_buku', $keyword);
        }

        $buku = $query->findAll();

        $data = [
            'title' => 'Katalog Buku',
            'buku' => $buku,
            'keyword' => $keyword
        ];
        return view('admin/buku/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Buku',
            'kategori' => $this->kategoriModel->findAll(), // For dropdown
        ];
        return view('admin/buku/create', $data);
    }

    public function store()
    {
        helper(['text', 'filesystem']);

        $validationRule = [
            'sampul' => [
                'label' => 'Gambar Sampul',
                'rules' => 'uploaded[sampul]|is_image[sampul]|mime_in[sampul,image/jpg,image/jpeg,image/gif,image/png]|max_size[sampul,2048]',
            ],
            'judul' => 'required',
            'pengarang' => 'required',
            'kategori_id' => 'required',
            'stok' => 'required|numeric'
        ];

        if (!$this->validate($validationRule)) {
            return redirect()->back()->withInput()->with('error', $this->validator->getErrors());
        }

        $img = $this->request->getFile('sampul');
        $newName = $img->getRandomName();
        $img->move(FCPATH . 'uploads/buku', $newName);

        $kodeBuku = 'BK-' . date('Ymd') . '-' . strtoupper(random_string('alnum', 4));

        $data = [
            'kode_buku'    => $kodeBuku,
            'kategori_id'  => $this->request->getPost('kategori_id'),
            'judul'        => $this->request->getPost('judul'),
            'sampul'       => $newName,
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'pengarang'    => $this->request->getPost('pengarang'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'stok'         => $this->request->getPost('stok'),
        ];

        $this->bukuModel->insert($data);
        return redirect()->to(site_url('admin/buku'))->with('success', 'Buku berhasil ditambahkan dengan Kode: ' . $kodeBuku);
    }

    public function edit($id)
    {
        $buku = $this->bukuModel->find($id);
        if (!$buku) {
            return redirect()->to(site_url('admin/buku'))->with('error', 'Data buku tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Buku',
            'buku' => $buku,
            'kategori' => $this->kategoriModel->findAll(),
        ];
        return view('admin/buku/edit', $data);
    }

    public function update($id)
    {
        $buku = $this->bukuModel->find($id);
        if (!$buku) {
            return redirect()->to(site_url('admin/buku'))->with('error', 'Data buku tidak ditemukan.');
        }

        $validationRule = [
            'judul' => 'required',
            'pengarang' => 'required',
            'kategori_id' => 'required',
            'stok' => 'required|numeric'
        ];

        $img = $this->request->getFile('sampul');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            $validationRule['sampul'] = [
                'label' => 'Gambar Sampul',
                'rules' => 'is_image[sampul]|mime_in[sampul,image/jpg,image/jpeg,image/gif,image/png]|max_size[sampul,2048]',
            ];
        }

        if (!$this->validate($validationRule)) {
            return redirect()->back()->withInput()->with('error', $this->validator->getErrors());
        }

        $data = [
            'kategori_id'  => $this->request->getPost('kategori_id'),
            'judul'        => $this->request->getPost('judul'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'pengarang'    => $this->request->getPost('pengarang'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'stok'         => $this->request->getPost('stok'),
        ];

        if ($img && $img->isValid() && !$img->hasMoved()) {
            // Delete old image
            if ($buku['sampul'] && file_exists(FCPATH . 'uploads/buku/' . $buku['sampul'])) {
                unlink(FCPATH . 'uploads/buku/' . $buku['sampul']);
            }
            
            $newName = $img->getRandomName();
            $img->move(FCPATH . 'uploads/buku', $newName);
            $data['sampul'] = $newName;
        }

        $this->bukuModel->update($id, $data);
        return redirect()->to(site_url('admin/buku'))->with('success', 'Buku berhasil diupdate');
    }

    public function delete($id)
    {
        $buku = $this->bukuModel->find($id);
        if ($buku) {
            if ($buku['sampul'] && file_exists(FCPATH . 'uploads/buku/' . $buku['sampul'])) {
                unlink(FCPATH . 'uploads/buku/' . $buku['sampul']);
            }
            $this->bukuModel->delete($id);
            return redirect()->to(site_url('admin/buku'))->with('success', 'Buku berhasil dihapus');
        }
        return redirect()->to(site_url('admin/buku'))->with('error', 'Data gagal dihapus');
    }
}

