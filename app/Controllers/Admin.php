<?php

namespace App\Controllers;

class Admin extends BaseController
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
            'title' => 'User Management',
        ];

        // $users = new \Myth\Auth\Models\UserModel();

        // $data ['users'] = $users->findAll();

        
        $this->builder->select('id, username, email, role');
        $query = $this->builder->get();

        $data['users'] = $query->getResult();

        return view('admin/index', $data);
    } 

    public function detail($id): string
    {
        $data = [
            'title' => 'User Detail',
        ];

        // $users = new \Myth\Auth\Models\UserModel();

        // $data ['users'] = $users->findAll();

        
        $this->builder->select('id, username, email, role');
        $this->builder->where('id', $id);
        $query = $this->builder->get();

        $data['user'] = $query->getRow();

        return view('admin/detail', $data);
    }  
}
