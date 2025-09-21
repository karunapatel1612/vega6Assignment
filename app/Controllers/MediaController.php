<?php namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use GuzzleHttp\Client;

class MediaController extends ResourceController
{
    public function search()
    {
        $q = $this->request->getGet('q');
        $type = $this->request->getGet('type') ?? 'images'; // images or videos

        if (!$q) return $this->respond(['error'=>'Missing q parameter'], 400);

        $client = new Client();
        $key = getenv('PIXABAY_API_KEY');
        $baseUrl = $type === 'videos' ? 'https://pixabay.com/api/videos/' : 'https://pixabay.com/api/';

        try {
            $resp = $client->request('GET', $baseUrl, [
                'query' => [
                    'key' => $key,
                    'q' => $q,
                    'per_page' => 20,
                ],
                'http_errors' => false,
            ]);
            $body = $resp->getBody()->getContents();
            // pass through raw JSON from Pixabay
            return $this->response->setHeader('Content-Type', 'application/json')->setBody($body);
        } catch (\Exception $e) {
            return $this->respond(['error' => 'Pixabay lookup failed', 'message' => $e->getMessage()], 500);
        }
    }
}
