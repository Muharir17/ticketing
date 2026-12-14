<?php

namespace App\Filters;

use App\Libraries\AuthContext;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $header = $request->getHeaderLine('Authorization');

        if (! preg_match('/Bearer\s+(\S+)/i', $header, $m)) {
            return service('response')->setStatusCode(401)->setJSON([
                'message' => 'Token tidak ditemukan',
            ]);
        }

        $db    = db_connect();
        $token = $db->table('api_tokens')->where('token', $m[1])->get()->getRow();

        if (! $token) {
            return service('response')->setStatusCode(401)->setJSON([
                'message' => 'Token tidak valid atau sudah kedaluwarsa',
            ]);
        }

        $user = $db->table('users')->where('id', $token->user_id)->get()->getRow();
        if (! $user) {
            return service('response')->setStatusCode(401)->setJSON([
                'message' => 'User tidak ditemukan',
            ]);
        }

        AuthContext::$user    = $user;
        AuthContext::$tokenId = (int) $token->id;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // CORS sederhana untuk kebutuhan development
        $response->setHeader('Access-Control-Allow-Origin', '*')
            ->setHeader('Access-Control-Allow-Headers', 'Authorization, Content-Type')
            ->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
    }
}
