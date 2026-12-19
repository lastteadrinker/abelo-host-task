<?php

declare(strict_types=1);

namespace Blog\Module\Category\Repository;

use Blog\Module\Category\Dto\Repository\CategoryRepositoryDto;
use PDO;

/** @phpstan-type CategoryRow array{id: int|string, name: string, description: string} */
final class CategoryRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function find(int $id): ?CategoryRepositoryDto
    {
        $statement = $this->pdo->prepare('SELECT id, name, description FROM categories WHERE id = ?');
        $statement->execute([$id]);
        /** @var CategoryRow|false $row */
        $row = $statement->fetch();

        return false === $row ? null : $this->mapCategory($row);
    }

    /** @return array<int, CategoryRepositoryDto> */
    public function findWithArticles(): array
    {
        $statement = $this->pdo->prepare(<<<'SQL'
            SELECT c.id, c.name, c.description
            FROM categories c
            WHERE EXISTS (
                SELECT 1 FROM article_category ac WHERE ac.category_id = c.id
            )
            ORDER BY c.id
            SQL);
        $statement->execute();

        $categories = [];

        /** @var CategoryRow $row */
        foreach ($statement as $row) {
            $categories[(int) $row['id']] = $this->mapCategory($row);
        }

        return $categories;
    }

    /** @return list<CategoryRepositoryDto> */
    public function findByArticle(int $articleId): array
    {
        $statement = $this->pdo->prepare(<<<'SQL'
            SELECT c.id, c.name, c.description
            FROM categories c
            JOIN article_category ac ON ac.category_id = c.id
            WHERE ac.article_id = ?
            ORDER BY c.name, c.id
            SQL);
        $statement->execute([$articleId]);

        /** @var list<CategoryRow> $rows */
        $rows = $statement->fetchAll();

        return array_map($this->mapCategory(...), $rows);
    }

    /** @param CategoryRow $row */
    private function mapCategory(array $row): CategoryRepositoryDto
    {
        return new CategoryRepositoryDto((int) $row['id'], $row['name'], $row['description']);
    }
}
