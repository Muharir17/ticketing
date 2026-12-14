<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function index()
    {
        $role = $this->request->getGet('role');

        $builder = (new UserModel())->orderBy('id', 'ASC');
        if (in_array($role, ['customer', 'officer', 'admin'], true)) {
            $builder->where('role', $role);
        }

        return view('admin/users/index', [
            'users' => $builder->findAll(),
            'role'  => $role,
        ]);
    }
}
