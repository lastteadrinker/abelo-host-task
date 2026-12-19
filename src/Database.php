<?php

declare(strict_types=1);

namespace Blog;

use PDO;

final class Database
{
    private const DEFAULT_HOST = '127.0.0.1';
    private const DEFAULT_PORT = '3306';
    private const DEFAULT_NAME = 'blog';
    private const DEFAULT_USER = 'blog';
    private const DEFAULT_PASSWORD = 'blog';

    public static function connect(): PDO
    {
        $host = getenv('DB_HOST') ?: self::DEFAULT_HOST;
        $port = getenv('DB_PORT') ?: self::DEFAULT_PORT;
        $name = getenv('DB_NAME') ?: self::DEFAULT_NAME;

        return new PDO(
            "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
            getenv('DB_USER') ?: self::DEFAULT_USER,
            getenv('DB_PASSWORD') ?: self::DEFAULT_PASSWORD,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => false,
            ],
        );
    }
}
