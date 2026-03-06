<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! function_exists('logged_in')) {
            helper('auth');
        }

        if (! logged_in()) {
            return redirect()->to('login');
        }

        if (empty($arguments)) {
            return;
        }

        $userRole = user()->role;

        if (! in_array($userRole, $arguments)) {
            // Jika sudah di halaman user, jangan redirect lagi untuk menghindari loop
            if ($request->getUri()->getPath() === 'user' || $request->getUri()->getPath() === '/user') {
                return;
            }
            return redirect()->to('user')->with('error', 'You do not have permission to access that page.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
