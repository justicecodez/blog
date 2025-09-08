<?php

namespace App\Actions\Admin\Guest;
use App\Services\Admin\Guest\LoginService;

class LoginAction
{
    /**
     * Create a new class instance.
     */
    protected $loginService;

    public function __construct(LoginService $loginService)
    {
        $this->loginService = $loginService;
    }

    public function handle(array $data): bool
    {
        return $this->loginService->handle($data);
    }
}
