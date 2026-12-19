<?php

declare(strict_types=1);

namespace Blog\Tests\Integration;

use Blog\Database;
use PDO;
use PHPUnit\Framework\TestCase;

final class SeederTest extends TestCase
{
    public function testRepeatedSeedPreservesRowsAndViews(): void
    {
        $this->seed();
        $pdo = Database::connect();
        $before = $this->snapshot($pdo);

        self::assertSame(4, $before['categories']);
        self::assertSame(16, $before['articles']);
        self::assertSame(26, $before['relations']);

        $pdo->exec("UPDATE articles SET views = views + 1 WHERE slug = 'morning-coffee'");
        $afterView = $this->snapshot($pdo);
        self::assertSame($before['views'] + 1, $afterView['views']);

        $this->seed();
        self::assertSame($afterView, $this->snapshot($pdo));
    }

    private function seed(): void
    {
        ob_start();

        try {
            require dirname(__DIR__, 2) . '/bin/seed.php';
        } finally {
            ob_end_clean();
        }
    }

    /** @return array{categories: int, articles: int, relations: int, views: int} */
    private function snapshot(PDO $pdo): array
    {
        $statement = $pdo->prepare(<<<'SQL'
            SELECT (SELECT COUNT(*) FROM categories) AS categories,
                   (SELECT COUNT(*) FROM articles) AS articles,
                   (SELECT COUNT(*) FROM article_category) AS relations,
                   (SELECT views FROM articles WHERE slug = 'morning-coffee') AS views
            SQL);
        $statement->execute();

        /** @var array{categories: int, articles: int, relations: int, views: int}|false $row */
        $row = $statement->fetch();
        self::assertNotFalse($row);

        return $row;
    }
}
