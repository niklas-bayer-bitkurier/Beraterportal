<?php

namespace Beraterportal\Services;

use Framework\Models\Sessions\Session;
use Framework\Services\Results\LoginResult;
use Framework\Services\Results\LogoutResult;
use Framework\Services\Results\SignupResult;

readonly class SessionService extends \Framework\Services\SessionService
{
    public function getLoginStatus(?Session $session): bool
    {
        return isset($session);
    }

    public function login(string $username, string $password): LoginResult
    {
        // TODO: Implement login() method.
    }

    public function logout(Session $session): LogoutResult
    {
        // TODO: Implement logout() method.
    }

    public function signup(string $username, string $password): SignupResult
    {
        // TODO: Implement signup() method.
    }
}