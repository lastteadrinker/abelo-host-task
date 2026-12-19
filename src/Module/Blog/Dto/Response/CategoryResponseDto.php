<?php

declare(strict_types=1);

namespace Blog\Module\Blog\Dto\Response;

use Blog\Module\Article\Enum\ArticleSort;

final class CategoryResponseDto implements PageResponseDtoInterface
{
    /**
     * @param list<ArticleCardResponseDto> $articles
     */
    public function __construct(
        private readonly CategoryItemResponseDto $category,
        private readonly array $articles,
        private readonly ArticleSort $sort,
        private readonly int $page,
        private readonly int $total,
        private readonly int $pageCount,
        private readonly int $firstPage,
        private readonly int $lastPage,
    ) {
    }

    public function getCategory(): CategoryItemResponseDto
    {
        return $this->category;
    }

    /** @return list<ArticleCardResponseDto> */
    public function getArticles(): array
    {
        return $this->articles;
    }

    public function getSort(): ArticleSort
    {
        return $this->sort;
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function getTotal(): int
    {
        return $this->total;
    }

    public function getPageCount(): int
    {
        return $this->pageCount;
    }

    public function getFirstPage(): int
    {
        return $this->firstPage;
    }

    public function getLastPage(): int
    {
        return $this->lastPage;
    }

    public function getTitle(): string
    {
        return $this->category->getName();
    }
}
