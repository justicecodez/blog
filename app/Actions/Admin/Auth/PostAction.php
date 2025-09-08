<?php

namespace App\Actions\Admin\Auth;

use App\Services\Admin\Auth\PostService;

class PostAction
{
    /**
     * Create a new class instance.
     */
    protected $post;

    public function __construct(PostService $postService)
    {
        $this->post = $postService;
    }

    public function handle(array $data)
    {
        return $this->post->handle($data);
    }
}
