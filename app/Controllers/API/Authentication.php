<?php

namespace App\Controllers\API;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use Firebase\JWT\JWT;

class Authentication extends BaseController
{
    use ResponseTrait;

    private UserModel $userModel;
    private string $secret;

    private int $expiration = 3600;
    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->secret = env('JWT_SECRET');
    }

    public function login()
    {
        $input = $this->request->getJSON(true);
        $rules = [
            'email' => 'required',
            'password' => 'required',
        ];

        if (!$this->validateData($input, $rules)) {
            return $this->respond([
               'status' => 'error',
               'message' => 'invalid credentials'
            ]);
        }

        $user = $this->userModel->where('email', $input['email'])->first();

        if (is_null($user)) {
            return $this->respond([
                'status' => 'error',
                'message' => 'invalid email or password'
            ]);
        }

        if(!password_verify($input['password'], $user['password'])){
            return $this->respond([
                'status' => 'error',
                'message' => 'invalid email or password'
            ]);
        };

        $issuedAt   = time();
        $payload = [
            'iat'  => $issuedAt,
            'exp'  => $issuedAt + $this->expiration,
            'sub'  => $user['id'],
        ];
        $token = JWT::encode($payload, $this->secret, 'HS256');

        return $this->respond([
            'status' => 'success',
            'token' => $token,
            'expires_in' => $this->expiration,
        ]);
    }
}
