<?php

require_once __DIR__ . '/../vendor/autoload.php';

$request = \Framework\Core\Request::fromGlobals();
$database = new \Framework\Database\MySqlDatabase(require_once __DIR__ . "/../config/database.php");
$app = new \Beraterportal\BeraterportalApplication($database);

$app->handleRequest($request)->send();