#!/usr/bin/env php
<?php
/**
 * CLI Migration Runner
 * Usage: php bin/migrate.php
 */

use App\Infrastructure\Database\Migrator;
use DI\ContainerBuilder;

require __DIR__ . '/../vendor/autoload.php';

// 1. Build the same container used by your Slim app
$containerBuilder = new ContainerBuilder();
$containerBuilder->addDefinitions(__DIR__ . '/../config/container.php');
$container = $containerBuilder->build();

try {
    echo "--- Starting Migrations ---\n";

    // 2. Pull the Migrator from the container
    // Because the container is configured to build PDO,
    // it will automatically inject the PDO instance into Migrator.
    $migrator = $container->get(Migrator::class);

    $migrated = $migrator->migrate();

    if (count($migrated) > 0) {
        echo "Successfully executed " . count($migrated) . " migration(s).\n";
    } else {
        echo "Database is already up to date. No migrations ran.\n";
    }

    echo "--- Migration Complete ---\n";
} catch (Exception $e) {
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}
