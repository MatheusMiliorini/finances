<?php

use Psr\Container\ContainerInterface;
use App\Infrastructure\Database\Migrator;
use Slim\Views\Twig;

return [
    'settings' => function () {
        return require __DIR__ . '/settings.php';
    },

    PDO::class => function (ContainerInterface $c) {
        $settings = $c->get('settings')['db'];
        $pdo = new PDO("sqlite:" . $settings['path'], null, null, $settings['flags']);

        return $pdo;
    },

    Migrator::class => function (ContainerInterface $c) {
        $migrator = new Migrator(
            $c->get(PDO::class),
            $c->get('settings')['db']['migrations_path']
        );
        return $migrator;
    },

    Twig::class => function (ContainerInterface $c) {
        return Twig::create(
            __DIR__ . '/../templates',
            ['cache' => false]
        );
    },

    // CategoryController::class => function ($c) {
    //     return new CategoryController(
    //         $c->get(CategoryRepository::class),
    //         $c->get(Twig::class)
    //     );
    // },
];
