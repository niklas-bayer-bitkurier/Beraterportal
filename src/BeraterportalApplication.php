<?php

namespace Beraterportal;

use Beraterportal\Repositories\SessionRepository;
use Beraterportal\Repositories\UserRepository;
use Framework\Core\App\Application;
use Framework\Core\Exceptions\TooManyMethodsOnRouteException;
use Framework\Core\Request;
use Framework\Core\Response;
use Framework\Core\Routing\RouteBuilder;
use Framework\Database\MySqlDatabase;
use Framework\Database\MySqlDatabaseCredentials;

readonly class BeraterportalApplication extends Application
{
    private SessionRepository $sessionRepository;
    private UserRepository $userRepository;
    public Request $request;

    public function __construct(MySqlDatabaseCredentials $credentials)
    {
        $database = new MySqlDatabase($credentials);
        $pdo = $database->getConnection();
        $this->sessionRepository = new SessionRepository($pdo);
        $this->userRepository = new UserRepository($pdo);
        $this->request = Request::fromGlobals($this->sessionRepository);
        parent::__construct($database);
    }

    public function handleRequest(?Request $request = null): Response
    {
        return parent::handleRequest($request ?? $this->request);
    }

    public function registerRoutes(): RouteBuilder
    {
        try {
            $builder = new RouteBuilder();
            $builder->get('/', function ($request) {
                return new Response("GET on endpoint /", 200);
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