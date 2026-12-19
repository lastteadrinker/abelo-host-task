<?php

declare(strict_types=1);

namespace Blog\Module\Article\Dto\Repository;

final class CategoryArticlesRepositoryDto
{
    /** @param list<ArticleRepositoryDto> $articles */
    public function __construct(
        private readonly int $categoryId,
        private readonly array $articles,
    ) {
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    /** @return list<ArticleRepositoryDto> */
    public function getArticles(): array
    {
        return $this->articles;
    }
}
