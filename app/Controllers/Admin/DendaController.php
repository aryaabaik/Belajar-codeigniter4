<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Denda;

class DendaController extends BaseController
{
    protected $dendaModel;

    public function __construct()
    {
        $this->dendaModel = new Denda();
    }

    public function index()
    {
        // Join for better readable data (Anggota Name, Buku Title)
        $dendaList = $this->dendaModel->getDendaWithPeminjaman();

        $data = [
            'title' => 'Mengatur Pembayaran Denda',
            'denda' => $dendaList,
        ];
        return view('admin/denda/index', $data);
    }

    public function bayar($id)
    {
        $denda = $this->dendaModel->getByIdWithPeminjaman($id);
        if (!$denda) {
            return redirect()->back()->with('error', 'Data Denda tidak ditemukan.');
        }

        if ($denda['status_bayar'] == 'lunas') {
            return redirect()->back()->with('error', 'Denda ini sudah lunas sebelumnya.');
        }

        $this->dendaModel->update($id, [
            'status_bayar' => 'lunas',
        ]);

        return redirect()->back()->with('success', 'Denda Rp ' . number_format($denda['jumlah_denda'], 0, ',', '.') . ' telah berhasil dilunasi.');
    }
}
