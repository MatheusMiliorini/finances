<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use DI\ContainerBuilder;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

$containerBuilder = new ContainerBuilder();
$containerBuilder->addDefinitions(__DIR__ . '/../config/container.php');
$container = $containerBuilder->build();

AppFactory::setContainer($container);
$app = AppFactory::create();

$app->addBodyParsingMiddleware();

$app->add(new \Slim\Middleware\MethodOverrideMiddleware());

// Load routes
(require __DIR__ . '/../config/routes.php')($app);

$app->run();
