<?php

declare(strict_types=1);

namespace Blog\Module\Blog\Dto\Response;

final class ArticleResponseDto implements PageResponseDtoInterface
{
    /**
     * @param list<CategoryItemResponseDto> $categories
     * @param list<ArticleCardResponseDto> $related
     * @param list<string> $paragraphs
     */
    public function __construct(
        private readonly ArticleCardResponseDto $article,
        private readonly array $categories,
        private readonly array $related,
        private readonly array $paragraphs,
    ) {
    }

    public function getArticle(): ArticleCardResponseDto
    {
        return $this->article;
    }

    /** @return list<CategoryItemResponseDto> */
    public function getCategories(): array
    {
        return $this->categories;
    }

    /** @return list<ArticleCardResponseDto> */
    public function getRelated(): array
    {
        return $this->related;
    }

    /** @return list<string> */
    public function getParagraphs(): array
    {
        return $this->paragraphs;
    }

    public function getTitle(): string
    {
        return $this->article->getTitle();
    }
}
