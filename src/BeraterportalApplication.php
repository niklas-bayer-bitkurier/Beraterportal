<?php

namespace Beraterportal;

use Framework\Core\App\Application;
use Framework\Core\Exceptions\TooManyMethodsOnRouteException;
use Framework\Core\Response;
use Framework\Core\Routing\RouteBuilder;

readonly class BeraterportalApplication extends Application
{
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