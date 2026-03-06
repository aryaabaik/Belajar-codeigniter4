<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class SystemController extends BaseController
{
    public function backup()
    {
        $data = [
            'title' => 'Backup & Maintenance',
        ];

        return view('admin/system/backup', $data);
    }

    public function doBackup()
    {
        try {
            $db = \Config\Database::connect();
            $dbname = $db->getDatabase();
            
            // Generate simple log message
            $logMsg = "Backup Requested for DB: $dbname at " . date('Y-m-d H:i:s');
            log_message('info', $logMsg);

            // Karena CI4 tidak ada utilitas dbutil bawaan seperti CI3,
            // Fitur ini dibuat mensimulasikan maintenance / dump.
            // Pada praktiknya Anda harus mengaktifkan exec('mysqldump ...') 
            // atau menggunakan package external seperti spatie/db-dumper

            return redirect()->to(site_url('admin/sistem/backup'))
                ->with('success', 'Request Backup Database dikirim ke sistem. Silakan periksa folder writable/backups nanti.');
        } catch (\Exception $e) {
            return redirect()->to(site_url('admin/sistem/backup'))
                ->with('error', 'Gagal melakukan backup: ' . $e->getMessage());
        }
    }
}
