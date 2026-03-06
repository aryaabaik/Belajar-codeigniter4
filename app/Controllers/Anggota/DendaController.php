<?php

namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Models\Denda;
use App\Models\Anggota;

class DendaController extends BaseController
{
    protected $dendaModel;
    protected $anggotaModel;

    public function __construct()
    {
        $this->dendaModel = new Denda();
        $this->anggotaModel = new Anggota();
    }

    public function index()
    {
        $anggota = $this->anggotaModel->where('user_id', user_id())->first();
        if (!$anggota) {
            return redirect()->back()->with('error', 'Data anggota tidak ditemukan.');
        }

        $dendaList = $this->dendaModel->getByAnggotaId($anggota['id']);

        $data = [
            'title' => 'Riwayat Denda Saya',
            'denda' => $dendaList
        ];

        return view('anggota/denda/index', $data);
    }

    public function bayarOnline($id)
    {
        // Validasi kepemilikan denda
        $anggota = $this->anggotaModel->where('user_id', user_id())->first();
        if (!$anggota) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data anggota tidak ditemukan.']);
        }

        $denda = $this->dendaModel->find($id);
        if (!$denda) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data denda tidak ditemukan.']);
        }

        if ($denda['status_bayar'] == 'lunas') {
            return $this->response->setJSON(['success' => false, 'message' => 'Denda ini sudah lunas sebelumnya.']);
        }

        $metodeBayar = $this->request->getPost('metode');
        $allowed = ['transfer_bca', 'transfer_mandiri', 'gopay', 'ovo', 'dana', 'qris'];

        if (!in_array($metodeBayar, $allowed)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Metode pembayaran tidak valid.']);
        }

        // Simulasi "pembayaran berhasil" (tandai lunas)
        $this->dendaModel->update($id, [
            'status_bayar' => 'lunas',
            'keterangan'   => ($denda['keterangan'] ?? 'Denda') . ' — Dibayar via ' . strtoupper($metodeBayar)
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Pembayaran Rp ' . number_format($denda['jumlah_denda'], 0, ',', '.') . ' berhasil melalui ' . strtoupper($metodeBayar) . '.',
        ]);
    }
}
