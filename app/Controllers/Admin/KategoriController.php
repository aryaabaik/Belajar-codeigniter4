<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Kategori;

class KategoriController extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new Kategori();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $query = $this->kategoriModel->select('kategori.*, COUNT(buku.id) as total_buku')
                                     ->join('buku', 'buku.kategori_id = kategori.id', 'left')
                                     ->groupBy('kategori.id');

        if ($keyword) {
            $query->like('nama_kategori', $keyword);
        }

        $data = [
            'title' => 'Manajemen Kategori',
            'kategori' => $query->findAll(),
            'keyword' => $keyword
        ];
        return view('admin/kategori/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Kategori',
        ];
        return view('admin/kategori/create', $data);
    }

    public function store()
    {
        $data = [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
        ];
        $this->kategoriModel->insert($data);
        return redirect()->to(site_url('admin/kategori'))->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Kategori',
            'kategori' => $this->kategoriModel->find($id),
        ];
        return view('admin/kategori/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
        ];
        $this->kategoriModel->update($id, $data);
        return redirect()->to(site_url('admin/kategori'))->with('success', 'Kategori berhasil diupdate');
    }

    public function delete($id)
    {
        $this->kategoriModel->delete($id);
        return redirect()->to(site_url('admin/kategori'))->with('success', 'Kategori berhasil dihapus');
    }
}
