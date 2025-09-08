<?php

namespace App\Services\Admin\Auth;

use App\Models\Post\Post;
use Illuminate\Support\Facades\Auth;

class GetPostService
{
    /**
     * Create a new class instance.
     */
    private $getPost;

    public function __construct(Post $post)
    {
        $this->getPost = $post;
    }

    public function handle()
    {
        return $this->getPost->where('user_id', Auth::id())->paginate();
    }
}
