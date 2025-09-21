<?php

namespace App\Controllers;

use App\Models\PostModel;
use CodeIgniter\RESTful\ResourceController;

class PostController extends ResourceController
{
    protected $postModel;
    public function __construct()
    {
        $this->postModel = new PostModel();
    }

    public function index()
    {
        $user = $_SERVER['user'] ?? null;
        if (!$user) {
            return redirect()->to('/login')->with('error', 'Please login first');
        }

        $page = $this->request->getGet('page') ?? 1;
        $perPage = 10;

        $builder = $this->postModel
            ->select('posts.*, users.name as author')
            ->join('users', 'users.id = posts.user_id')
            ->orderBy('created_at', 'DESC');

        if (strtolower($user['name']) !== 'admin') {
            $builder->where('posts.user_id', $user['uid']);
        }

        $posts = $builder->paginate($perPage);
        $pager = $this->postModel->pager;

        return view('dashboard', [
            'posts' => $posts,
            'pager' => $pager,
            'user'  => $user,
        ]);
    }

    public function create()
    {
        if (isset($_POST['title']) && isset($_POST['body'])) {
            $user = $_SERVER['user'] ?? null;
            if (!$user) return $this->respond(['error' => 'Unauthorized'], 401);

            $title = $this->request->getPost('title');
            $body  = $this->request->getPost('body');
            $cover = $this->request->getPost('cover_media_url');
            $media_type = $this->request->getPost('media_type');
            $slug = $this->postModel->makeSlug($title);
            $this->postModel->insert([
                'user_id' => $user['uid'],
                'title' => $title,
                'slug'  => $slug,
                'body'  => $body,
                'cover_media_url' => $cover,
                'media_type' => $media_type,
            ]);

            return $this->respondCreated(['message' => 'Post created']);
        } else {

            return view('create');
        }
    }

    public function update($id = null)
    {
        $user = $_SERVER['user'] ?? null;
        if (!$user) {
            return $this->respond(['error' => 'Unauthorized'], 401);
        }

        $post = $this->postModel->find($id);
        if (!$post) {
            return $this->respondNotFound(['error' => 'Post not found']);
        }

        if (strtolower($user['name']) !== 'admin' && $post['user_id'] != $user['uid']) {
            return $this->respond(['error' => 'Forbidden'], 403);
        }

        $data = [
            'title'           => $this->request->getPost('title') ?? $post['title'],
            'body'            => $this->request->getPost('body') ?? $post['body'],
            'cover_media_url' => $this->request->getPost('cover_media_url') ?? $post['cover_media_url'],
            'media_type'      => $this->request->getPost('media_type') ?? $post['media_type'],
        ];

        if ($this->postModel->update($id, $data)) {
            return $this->respond(['message' => 'Post updated successfully']);
        }

        return $this->respond(['error' => 'Failed to update post'], 500);
    }


    public function delete($id = null)
    {
        $user = $_SERVER['user'] ?? null;
        if (!$user) {
            return $this->respond(['error' => 'Unauthorized'], 401);
        }

        $post = $this->postModel->find($id);
        if (!$post) {
            return $this->respondNotFound(['error' => 'Post not found']);
        }

        if (strtolower($user['name']) !== 'admin' && $post['user_id'] != $user['uid']) {
            return $this->respond(['error' => 'Forbidden'], 403);
        }

        if ($this->postModel->delete($id)) { 
            return $this->respond(['message' => 'Post deleted successfully']);
        }

        return $this->respond(['error' => 'Failed to delete post'], 500);
    }


    public function show($slug = null)
    {
        $post = $this->postModel->where('slug', $slug)->first();
        if (!$post) return $this->failNotFound('Post not found');
        return view('post_view', ['post' => $post]);
    }

    public function edit($id = null)
    {
        $post = $this->postModel->where('id', $id)->first();
        if (!$post) return $this->failNotFound('Post not found');
        return view('edit', ['post' => $post]);
    }

 public function search()
{
    $user = $_SERVER['user'];
    $title = $this->request->getGet('title');
    $author = $this->request->getGet('author');

    $postModel = new PostModel();

    $builder = $postModel
        ->select('posts.*, users.name as author')
        ->join('users', 'users.id = posts.user_id');

    if (strtolower($user['name']) !== 'admin') {
        $builder->where('posts.user_id', $user['uid']); 
    }

    if ($title) {
        $builder->like('posts.title', $title);
    }
    if ($author) {
        $builder->like('users.name', $author);
    }

    $posts = $builder->orderBy('posts.created_at', 'DESC')->get()->getResultArray();

    return $this->response->setJSON(['posts' => $posts]);
}


}
