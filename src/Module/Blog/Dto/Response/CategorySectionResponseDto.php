<?php

declare(strict_types=1);

namespace Blog\Module\Blog\Dto\Response;

final class CategorySectionResponseDto
{
    /**
     * @param list<ArticleCardResponseDto> $articles
     */
    public function __construct(
        private readonly CategoryItemResponseDto $category,
        private readonly array $articles,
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
}
