<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Anggota;

class AuthSyncFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! function_exists('logged_in')) {
            helper('auth');
        }

        // Hanya proses jika sudah login
        if (logged_in()) {
            $user = user();
            
            // Jika role adalah anggota, pastikan ada di tabel anggota
            if ($user->role === 'anggota') {
                $anggotaModel = new Anggota();
                $existing = $anggotaModel->where('user_id', $user->id)->first();
                
                if (!$existing) {
                    // Otomatis tambahkan ke tabel anggota jika belum ada
                    // Kita gunakan data minimal dari users, nis kita buat placeholder unik
                    $anggotaModel->insert([
                        'user_id' => $user->id,
                        'nis'     => 'AGT-' . $user->id . '-' . time(),
                        'name'    => $user->username,
                        'kelas'   => 'Belum Diatur',
                        'alamat'  => 'Belum Diatur',
                        'no_hp'   => '000000' . $user->id,
                    ]);
                }
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
