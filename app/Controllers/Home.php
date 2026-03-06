<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        if (logged_in()) {
            $role = user()->role;
            if ($role == 'admin') {
                return redirect()->to(site_url('admin'));
            } elseif ($role == 'petugas') {
                return redirect()->to(site_url('petugas'));
            } elseif ($role == 'anggota') {
                return redirect()->to(site_url('anggota'));
            }
            return redirect()->to(site_url('user'));
        }
        return view('auth/login');
    }

        public function register(): string
    {
        return view('auth/register');
    }

    public function dashboard(): string
    {
        return view('admin/index');
    }
}
