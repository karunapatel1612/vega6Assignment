<?php

namespace App\Database\Seeds;
     //<?php namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\PostModel;

class PostsSeeder extends Seeder
{
    public function run()
    {
        $postModel = new PostModel();

        $postModel->insert([
            'user_id' => 1,
            'title' => 'First Blog',
            'slug'  => $postModel->makeSlug('First Blog'),
            'body'  => 'This is a first blog',
            'cover_media_url' => null,
            'media_type' => null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $postModel->insert([
            'user_id' => 2,
            'title' => 'Second Blog',
            'slug'  => $postModel->makeSlug('Second Blog'),
            'body'  => 'This is a second blog',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    


    }
}
