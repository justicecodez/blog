<?php

namespace App\Services\Admin\Auth;

use App\Models\Post\Post;

class DeletePostService
{
    /**
     * Create a new class instance.
     */
    private $delete;

    public function __construct(Post $post)
    {
        $this->delete = $post;
    }

    public function handle($data)
    {
        $post = $this->delete->find($data);
        $post->delete();

        return true;
    }
}
