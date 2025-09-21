<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getHeaderLine('Authorization');
        $token = null;

        // First check: header (for API requests)
        if ($authHeader && preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            $token = $matches[1];
        }
        // Fallback: session token (for browser after login)
        elseif (session()->has('token')) {
            $token = session()->get('token');
        }

        if (!$token) {
            return redirect()->to('/login')->with('error', 'Unauthorized access');
        }

        try {
            $decoded = JWT::decode($token, new Key(getenv('JWT_SECRET'), 'HS256'));

            // Store decoded user globally so controllers can access
            $_SERVER['user'] = [
                'uid'  => $decoded->uid,
                'name' => $decoded->name,
            ];
        } catch (\Exception $e) {
            return redirect()->to('/login')->with('error', 'Invalid or expired token');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nothing
    }
}
