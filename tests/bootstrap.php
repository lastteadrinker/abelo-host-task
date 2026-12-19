<?php

declare(strict_types=1);

if ('blog_test' !== getenv('DB_NAME')) {
    throw new RuntimeException('Run tests with make test to use an isolated database.');
}

require dirname(__DIR__) . '/vendor/autoload.php';
