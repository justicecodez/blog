<?php

namespace App\Services\Admin\Guest;
use Illuminate\Support\Facades\Auth;

class LoginService
{
    /**
     * Create a new class instance.
     */
    public function handle(array $data): bool
    {
        return Auth::attempt($data);
    }
}
