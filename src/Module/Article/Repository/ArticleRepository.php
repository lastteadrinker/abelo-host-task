<?php

declare(strict_types=1);

namespace Blog\Module\Article\Repository;

use Blog\Module\Article\Dto\Repository\ArticleDetailsRepositoryDto;
use Blog\Module\Article\Dto\Repository\ArticleRepositoryDto;
use Blog\Module\Article\Dto\Repository\CategoryArticlesRepositoryDto;
use Blog\Module\Article\Enum\ArticleSort;
use Generator;
use PDO;

/**
 * @phpstan-type ArticleRow array{
 *     id: int|string, image: string, title: string, description: string,
 *     published_at: string, views: int|string
 * }
 * @phpstan-type CategoryArticleRow array{
 *     id: int|string, image: string, title: string, description: string,
 *     published_at: string, views: int|string, category_id: int|string
 * }
 * @phpstan-type ArticleDetailsRow array{
 *     id: int|string, image: string, title: string, description: string,
 *     published_at: string, views: int|string, body: string
 * }
 */
final class ArticleRepository
{
    private const ORDER_BY_DATE = 'a.published_at DESC, a.id DESC';
    private const ORDER_BY_VIEWS = 'a.views DESC, a.published_at DESC, a.id DESC';

    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @return Generator<int, CategoryArticlesRepositoryDto> */
    public function latestByCategory(int $limit): Generator
    {
        $statement = $this->pdo->prepare(<<<'SQL'
            WITH ranked AS (
                SELECT ac.category_id, ac.article_id,
                       ROW_NUMBER() OVER (
                           PARTITION BY ac.category_id
                           ORDER BY a.published_at DESC, a.id DESC
                       ) AS position
                FROM article_category ac
                JOIN articles a ON a.id = ac.article_id
            )
            SELECT r.category_id, a.id, a.title, a.description,
                   a.image, a.published_at, a.views
            FROM ranked r
            JOIN articles a ON a.id = r.article_id
            WHERE r.position <= :limit
            ORDER BY r.category_id, r.position
            SQL);
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        $categoryId = null;
        $articles = [];

        try {
            /** @var CategoryArticleRow $row */
            foreach ($statement as $row) {
                $rowCategoryId = (int) $row['category_id'];

                if (null !== $categoryId && $categoryId !== $rowCategoryId) {
                    yield new CategoryArticlesRepositoryDto($categoryId, $articles);
                    $articles = [];
                }

                $categoryId = $rowCategoryId;
                $articles[] = $this->mapArticle($row);
            }

            if (null !== $categoryId) {
                yield new CategoryArticlesRepositoryDto($categoryId, $articles);
            }
        } finally {
            $statement->closeCursor();
        }
    }

    public function countByCategory(int $id): int
    {
        $statement = $this->pdo->prepare('SELECT COUNT(*) FROM article_category WHERE category_id = ?');
        $statement->execute([$id]);

        return (int) $statement->fetchColumn();
    }

    /** @return list<ArticleRepositoryDto> */
    public function findByCategory(int $id, ArticleSort $sort, int $limit, int $offset): array
    {
        $order = match ($sort) {
            ArticleSort::Date => self::ORDER_BY_DATE,
            ArticleSort::Views => self::ORDER_BY_VIEWS,
        };

        $statement = $this->pdo->prepare(<<<SQL
            SELECT a.id, a.title, a.description, a.image, a.published_at, a.views
            FROM articles a
            JOIN article_category ac ON ac.article_id = a.id
            WHERE ac.category_id = :category
            ORDER BY {$order}
            LIMIT :limit OFFSET :offset
            SQL);
        $statement->bindValue('category', $id, PDO::PARAM_INT);
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->bindValue('offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        /** @var list<ArticleRow> $rows */
        $rows = $statement->fetchAll();

        return array_map($this->mapArticle(...), $rows);
    }

    public function findDetails(int $id): ?ArticleDetailsRepositoryDto
    {
        $statement = $this->pdo->prepare(<<<'SQL'
            SELECT id, title, description, image, published_at, views, body
            FROM articles WHERE id = ?
            SQL);
        $statement->execute([$id]);
        /** @var ArticleDetailsRow|false $row */
        $row = $statement->fetch();

        return false === $row ? null : new ArticleDetailsRepositoryDto($this->mapArticle($row), $row['body']);
    }

    public function incrementViews(int $id): void
    {
        $statement = $this->pdo->prepare('UPDATE articles SET views = views + 1 WHERE id = ?');
        $statement->execute([$id]);
    }

    /** @return list<ArticleRepositoryDto> */
    public function findRelated(int $articleId, int $limit): array
    {
        $statement = $this->pdo->prepare(<<<'SQL'
            SELECT a.id, a.title, a.description, a.image, a.published_at, a.views
            FROM articles a
            JOIN (
                SELECT candidate.article_id, COUNT(*) AS shared_categories
                FROM article_category current_article
                JOIN article_category candidate ON candidate.category_id = current_article.category_id
                WHERE current_article.article_id = :article
                  AND candidate.article_id <> current_article.article_id
                GROUP BY candidate.article_id
            ) related ON related.article_id = a.id
            ORDER BY related.shared_categories DESC, a.published_at DESC, a.id DESC
            LIMIT :limit
            SQL);
        $statement->bindValue('article', $articleId, PDO::PARAM_INT);
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        /** @var list<ArticleRow> $rows */
        $rows = $statement->fetchAll();

        return array_map($this->mapArticle(...), $rows);
    }

    /** @param ArticleRow $row */
    private function mapArticle(array $row): ArticleRepositoryDto
    {
        return new ArticleRepositoryDto(
            (int) $row['id'],
            $row['image'],
            $row['title'],
            $row['description'],
            $row['published_at'],
            $row['views'],
        );
    }
}
