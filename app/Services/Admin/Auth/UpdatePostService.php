<?php

namespace App\Services\Admin\Auth;

use App\Models\Post\Post;

class UpdatePostService
{
    /**
     * Create a new class instance.
     */
    private $update;
    public function __construct(Post $post)
    {
        $this->update=$post;
    }

    public function handle($data) {
        $publish=array_key_exists('draft', $data) ? 0:1;

        $this->update->where('id', $data['id'])->update([
          'title'=>$data['title'],
          'content'=>$data['content'],
          'author'=>$data['author'],
          'publish'=>$publish,
        ]);

        return true;
    }
}
