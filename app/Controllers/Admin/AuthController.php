<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function loginForm()
    {
        if (session()->get('admin_id')) {
            return redirect()->to('/admin');
        }
        return view('admin/login', ['error' => session()->getFlashdata('error')]);
    }

    public function login()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = (new UserModel())->where('email', $email)->first();

        if (! $user || ! password_verify($password, $user['password_hash'])
            || $user['role'] !== 'admin') {
            session()->setFlashdata('error', 'Email atau password salah');
            return redirect()->to('/admin/login');
        }

        session()->set('admin_id', (int) $user['id']);
        session()->set('admin_name', $user['name']);

        return redirect()->to('/admin');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login');
    }
}
