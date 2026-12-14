<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

// Filter session-based untuk halaman admin web
class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $adminId = session()->get('admin_id');
        if (! $adminId) {
            return redirect()->to('/admin/login');
        }

        // Pastikan user masih ada dan benar-benar berperan admin
        $user = db_connect()->table('users')->where('id', $adminId)->get()->getRow();
        if (! $user || $user->role !== 'admin') {
            session()->remove('admin_id');
            return redirect()->to('/admin/login');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
