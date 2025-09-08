<?php

namespace App\Http\Controllers\Auth\Admin;

use App\Actions\Admin\Auth\PostAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Auth\PostRequest;
use App\Http\Requests\Admin\Auth\UpdatePostRequest;
use App\Services\Admin\Auth\DeletePostService;
use App\Services\Admin\Auth\GetPostByIdService;
use App\Services\Admin\Auth\GetPostCountService;
use App\Services\Admin\Auth\GetPostService;
use App\Services\Admin\Auth\UpdatePostService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard(GetPostService $getPostService, GetPostCountService $getPostCountService)
    {
        $data = $getPostService->handle();
        $counting = $getPostCountService->handle();

        return view('auth.admin.dashboard.dashboard', ['data' => $data, 'counting' => $counting]);
    }

    public function getPost(GetPostByIdService $getPostByIdService) {
        $data=$getPostByIdService->getPostByUser(Auth::id());
        return view('auth.admin.post.post', ['data'=> $data]);
    }

    public function deletePost(Request $request, DeletePostService $deletePostService)
    {
        $id = $request->id;
        $isDeleted = $deletePostService->handle($id);
        if (! $isDeleted) {
            return back()->with('error', 'Unable to delete');
        }

        return back()->with('msg', 'deleted successfully');
    }

    public function editPost(Request $request, GetPostByIdService $getPostByIdService) {
        $id=$request->id;
        $getData=$getPostByIdService->handle($id);
        if ($getData->isEmpty()) {
            return back()->with('msg', 'Invalid Data');
        }

        return view('auth.admin.edit.edit', ['data'=>$getData]);
    }

    public function updatePost(UpdatePostRequest $request, UpdatePostService $updatePostService){
        $validated=$request->validated();
        $isUpdated=$updatePostService->handle($validated, );
        if (!$isUpdated) {
            return back()->with('msg', 'Unable to update');
        }
        return back()->with('msg', 'updated successfully');
    }

    public function post(PostRequest $request, PostAction $postAction)
    {
        $validated = $request->validated();

        $saveData = $postAction->handle($validated);
        if (! $saveData) {
            return redirect()->route('admin.dashboard')->with('msg', 'Unable to save post');
        }

        return to_route('admin.get.post')->with('msg', 'saved successfully');
    }
}
