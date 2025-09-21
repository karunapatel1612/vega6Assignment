<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;
use Firebase\JWT\JWT;

class AuthController extends Controller
{
    protected $helpers = ['form', 'url'];

    public function register()
    {
        if ($this->request->getMethod() === 'post') {
            $userModel = new UserModel();

            $data = [
                'name'     => $this->request->getPost('name'),
                'email'    => $this->request->getPost('email'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            ];

            $userModel->insert($data);

            return redirect()->to('/login')->with('success', 'Registration successful. Please login.');
        }

        return view('register');
    }
    public function login()
    {
        $request = service('request');

        if (isset($_POST['email']) && isset($_POST['password'])) {
            $email    = $request->getPost('email');
            $password = $request->getPost('password');

            $userModel = new \App\Models\UserModel();
            $user = $userModel->where('email', $email)->first();

            if (!$user) {
                return $this->response->setStatusCode(401)
                    ->setJSON(['error' => 'Email not registered']);
            }

            if (!password_verify($password, $user['password'])) {
                return $this->response->setStatusCode(401)
                    ->setJSON(['error' => 'Invalid password']);
            }

            $secret = getenv('JWT_SECRET');
            $payload = [
                'iat'  => time(),
                'exp'  => time() + 3600,
                'uid'  => $user['id'],
                'name' => $user['name']
            ];

            $token = JWT::encode($payload, $secret, 'HS256');
            session()->set('token', $token);

            return $this->response->setJSON(['token' => $token]);
        }
        return view('login');
    }



    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Logged out successfully');
    }

    public function refresh()
    {
        $token = session()->get('token') ?? null;
        if (!$token) {
            return $this->response->setStatusCode(401)
                ->setJSON(['error' => 'No token']);
        }

        try {
            $decoded = \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key(getenv('JWT_SECRET'), 'HS256'));
            $payload = [
                'iat'  => time(),
                'exp'  => time() + 3600,
                'uid'  => $decoded->uid,
                'name' => $decoded->name
            ];

            $newToken = \Firebase\JWT\JWT::encode($payload, getenv('JWT_SECRET'), 'HS256');
            session()->set('token', $newToken);

            return $this->response->setJSON(['token' => $newToken]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(401)
                ->setJSON(['error' => 'Invalid token']);
        }
    }
}
