<?php

declare(strict_types=1);

use Blog\Database;

require dirname(__DIR__) . '/vendor/autoload.php';

/** @var array{
 *     categories: array<string, string>,
 *     articles: array<string, array{
 *         image: string,
 *         title: string,
 *         description: string,
 *         published_at: string,
 *         views: int,
 *         categories: list<string>,
 *         paragraphs: list<string>
 *     }>
 * } $data
 */
$data = require dirname(__DIR__) . '/database/seed-data.php';
$pdo = Database::connect();
$pdo->beginTransaction();

try {
    $insertCategory = $pdo->prepare(<<<'SQL'
        INSERT INTO categories (name, description) VALUES (?, ?)
        ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)
        SQL);
    $insertArticle = $pdo->prepare(<<<'SQL'
        INSERT INTO articles (slug, image, title, description, body, published_at, views)
        VALUES (?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)
        SQL);
    $insertRelation = $pdo->prepare(<<<'SQL'
        INSERT INTO article_category (article_id, category_id) VALUES (?, ?)
        ON DUPLICATE KEY UPDATE article_id = article_id
        SQL);

    $categoryIds = [];
    foreach ($data['categories'] as $name => $description) {
        $insertCategory->execute([$name, $description]);
        $categoryIds[$name] = (int) $pdo->lastInsertId();
    }

    foreach ($data['articles'] as $slug => $article) {
        $insertArticle->execute([
            $slug,
            '/assets/images/' . $article['image'] . '.jpg',
            $article['title'],
            $article['description'],
            implode("\n\n", $article['paragraphs']),
            $article['published_at'],
            $article['views'],
        ]);

        $articleId = (int) $pdo->lastInsertId();

        foreach ($article['categories'] as $category) {
            $insertRelation->execute([$articleId, $categoryIds[$category]]);
        }
    }

    $pdo->commit();
    echo "Демонстрационные категории и статьи добавлены.\n";
} catch (Throwable $exception) {
    $pdo->rollBack();
    throw $exception;
}
