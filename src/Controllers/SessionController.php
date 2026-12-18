<?php

namespace Beraterportal\Controllers;

use Beraterportal\Services\SessionService;
use Framework\Core\Request;
use Framework\Core\Response;

readonly class SessionController
{
    public function __construct(private SessionService $sessionService)
    {
    }

    public function getLoginStatus(Request $request): Response
    {
        $status = $this->sessionService->getLoginStatus($request->session);
        if ($status)
        {
            return new Response("Logged in", 200);
        }
        return new Response("Not logged in", 200);
    }
}