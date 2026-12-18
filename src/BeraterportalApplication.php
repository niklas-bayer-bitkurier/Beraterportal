<?php

namespace Beraterportal;

use Beraterportal\Controllers\SessionController;
use Beraterportal\Repositories\SessionRepository;
use Beraterportal\Repositories\UserRepository;
use Beraterportal\Services\SessionService;
use Framework\Core\App\Application;
use Framework\Core\Exceptions\TooManyMethodsOnRouteException;
use Framework\Core\Request;
use Framework\Core\Response;
use Framework\Core\Routing\RouteBuilder;
use Framework\Database\MySqlDatabase;
use Framework\Database\MySqlDatabaseCredentials;

readonly class BeraterportalApplication extends Application
{
    private SessionController $sessionController;
    private SessionService $sessionService;
    private UserRepository $userRepository;
    public Request $request;

    public function __construct(MySqlDatabaseCredentials $credentials)
    {
        $database = new MySqlDatabase($credentials);
        $sessionRepository = new SessionRepository($database);
        $this->userRepository = new UserRepository($database);
        $this->sessionService = new SessionService($sessionRepository, $this->userRepository);
        $this->sessionController = new SessionController($this->sessionService);
        parent::__construct($sessionRepository);
    }

    public function registerRoutes(): RouteBuilder
    {
        try {
            $builder = new RouteBuilder();
            $builder->get('/', function ($request) {
                return new Response("GET on endpoint /", 200);
            });
            $builder->get('/login', function ($request) {
                return $this->sessionController->getLoginStatus($request);
            });
            return $builder;
        } catch (TooManyMethodsOnRouteException $e) {
            $response = new Response(get_class($e), 500);
            $response->body = [$e->getMessage()];
            $response->headers = ["Content-Type: application/json; charset=UTF-8"];
            $response->send();
            exit;
        }
    }
}