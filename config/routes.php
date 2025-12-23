<?php

use App\Infrastructure\Controller\AccountController;
use App\Infrastructure\Controller\AuthController;
use App\Infrastructure\Controller\CategoryController;
use App\Infrastructure\Middleware\AuthMiddleware;
use Slim\Routing\RouteCollectorProxy;
use Slim\App;

return function (App $app): void {
    $app->get('/', function ($request, $response) {
        return $response
            ->withHeader('Location', '/categories')
            ->withStatus(302);
    });

    $app->get('/login', [AuthController::class, 'showLoginForm']);
    $app->post('/login', [AuthController::class, 'login']);
    $app->get('/register', [AuthController::class, 'showRegisterForm']);
    $app->post('/register', [AuthController::class, 'register']);
    $app->get('/logout', [AuthController::class, 'logout']);

    $app->group('', function (RouteCollectorProxy $appGroup) {
        $appGroup->group('/categories', function (RouteCollectorProxy $group) {
            $group->get('', [CategoryController::class, 'list']);

            $group->get('/create', [CategoryController::class, 'showCreateForm']);
            $group->get('/{id:[0-9]+}/edit', [CategoryController::class, 'showEditForm']);

            $group->post('', [CategoryController::class, 'create']);
            $group->put('/{id:[0-9]+}', [CategoryController::class, 'update']);
            $group->delete('/{id:[0-9]+}', [CategoryController::class, 'delete']);
        });

        $appGroup->group('/accounts', function (RouteCollectorProxy $group) {
            $group->get('', [AccountController::class, 'list']);

            $group->get('/create', [AccountController::class, 'showCreateForm']);
            $group->get('/{id:[0-9]+}/edit', [AccountController::class, 'showEditForm']);

            $group->post('', [AccountController::class, 'create']);
            $group->put('/{id:[0-9]+}', [AccountController::class, 'update']);
            $group->delete('/{id:[0-9]+}', [AccountController::class, 'delete']);
        });
    })->add(AuthMiddleware::class);
};
