<?php

use App\Infrastructure\Controller\AccountController;
use App\Infrastructure\Controller\CategoryController;
use Slim\Routing\RouteCollectorProxy;
use Slim\App;

return function (App $app): void {
    $app->group('/categories', function (RouteCollectorProxy $group) {
        $group->get('', [CategoryController::class, 'list']);

        $group->get('/create', [CategoryController::class, 'showCreateForm']);
        $group->get('/{id:[0-9]+}/edit', [CategoryController::class, 'showEditForm']);

        $group->post('', [CategoryController::class, 'create']);
        $group->put('/{id:[0-9]+}', [CategoryController::class, 'update']);
        $group->delete('/{id:[0-9]+}', [CategoryController::class, 'delete']);
    });

    $app->group('/accounts', function (RouteCollectorProxy $group) {
        $group->get('', [AccountController::class, 'list']);

        $group->get('/create', [AccountController::class, 'showCreateForm']);
        $group->get('/{id:[0-9]+}/edit', [AccountController::class, 'showEditForm']);

        $group->post('', [AccountController::class, 'create']);
        $group->put('/{id:[0-9]+}', [AccountController::class, 'update']);
        $group->delete('/{id:[0-9]+}', [AccountController::class, 'delete']);
    });
};
