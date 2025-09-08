<?php

namespace App\Services\Admin\Auth;

use App\Models\Post\Post;
use Illuminate\Support\Facades\DB;

class GetPostCountService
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
        $data = DB::select('
          SELECT * FROM ((SELECT count(id) as total FROM posts)total cross join
                    (SELECT count(id) as publish from posts where publish="1") publish cross join
                    (SELECT count(id) as draft FROM posts where publish="0") draft
          )
      ');

        return $data;

    }
}
