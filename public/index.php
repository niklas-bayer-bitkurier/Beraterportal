<?php

require_once __DIR__ . '/../vendor/autoload.php';

$app = new \Beraterportal\BeraterportalApplication(
    require_once __DIR__ . "/../config/database.php"
);
$app->createResponse()->send();