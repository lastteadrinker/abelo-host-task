<?php

declare(strict_types=1);

namespace Blog\Module\Article\Dto\Result;

use Blog\Module\Article\Dto\Repository\ArticleRepositoryDto;

final class ArticlePageResultDto
{
    /** @param list<ArticleRepositoryDto> $articles */
    public function __construct(
        private readonly array $articles,
        private readonly int $total,
        private readonly int $pageCount,
    ) {
    }

    /** @return list<ArticleRepositoryDto> */
    public function getArticles(): array
    {
        return $this->articles;
    }

    public function getTotal(): int
    {
        return $this->total;
    }

    public function getPageCount(): int
    {
        return $this->pageCount;
    }
}
