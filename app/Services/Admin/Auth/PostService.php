<?php

namespace App\Services\Admin\Auth;

use App\Models\Post\Post;
use Illuminate\Support\Facades\Auth;

class PostService
{
    /**
     * Create a new class instance.
     */
    private $post;

    public function __construct(Post $post)
    {
        $this->post = $post;
    }

    public function handle(array $data)
    {
        $this->post->title = $data['title'];
        $this->post->content = $data['content'];
        $this->post->author = $data['author'];
        $this->post->user_id = Auth::id();
        if (array_key_exists('draft', $data)) {
            $this->post->publish = 0;
        }
        $this->post->save();

        return true;
    }
}
