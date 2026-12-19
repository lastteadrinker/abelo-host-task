<?php

declare(strict_types=1);

namespace Blog\Module\Blog\Dto\Request;

use Blog\Module\Article\Enum\ArticleSort;

final class CategoryArticlesRequestDto
{
    public function __construct(
        private readonly int $categoryId,
        private readonly int $page,
        private readonly ArticleSort $sort,
    ) {
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function getSort(): ArticleSort
    {
        return $this->sort;
    }
}
