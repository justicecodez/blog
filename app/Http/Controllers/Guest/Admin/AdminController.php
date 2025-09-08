<?php

namespace App\Http\Controllers\Guest\Admin;

use App\Actions\Admin\Guest\LoginAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Guest\AdminRequest;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('guest.admin.login');
    }

    public function login(Request $req, AdminRequest $request, LoginAction $loginAction)
    {
        $validated = $request->validated();
        $isAuthenticated = $loginAction->handle($validated);
        if (! $isAuthenticated) {
            return redirect()->route('admin.login')->with('message', 'Incorrect Credentials');
        }

        $req->session()->regenerate();

        return redirect()->route('admin.dashboard');

    }
}
