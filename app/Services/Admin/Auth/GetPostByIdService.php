<?php

namespace App\Services\Admin\Auth;

use App\Models\Post\Post;

class GetPostByIdService
{
    /**
     * Create a new class instance.
     */
    private $post;
    public function __construct(Post $post)
    {
        $this->post=$post;
    }

    public function handle($data) {
        return $this->post->where('id', $data)->get();
    }

    public function getPostByUser($data) {
        return $this->post->where('user_id', $data)->get();
    }
}
