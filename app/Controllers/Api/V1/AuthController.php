<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use App\Libraries\AuthContext;
use App\Models\ApiTokenModel;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        $body = $this->request->getJSON(true) ?? $this->request->getPost();

        $email    = $body['email'] ?? '';
        $password = $body['password'] ?? '';

        $user = (new UserModel())->where('email', $email)->first();

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return $this->response->setStatusCode(401)->setJSON([
                'message' => 'Email atau password salah',
            ]);
        }

        // Buat token acak dan simpan (pengganti Sanctum)
        $token = bin2hex(random_bytes(32));
        (new ApiTokenModel())->insert([
            'user_id'    => $user['id'],
            'token'      => $token,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'token' => $token,
            'user'  => [
                'id'    => (int) $user['id'],
                'name'  => $user['name'],
                'email' => $user['email'],
                'role'  => $user['role'],
            ],
        ]);
    }

    // Cabut (revoke) token yang sedang dipakai request ini
    public function logout()
    {
        if (AuthContext::$tokenId) {
            (new ApiTokenModel())->delete(AuthContext::$tokenId);
        }

        return $this->response->setJSON([
            'message' => 'Berhasil logout',
        ]);
    }
}
