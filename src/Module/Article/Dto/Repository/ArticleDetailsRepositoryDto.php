<?php

declare(strict_types=1);

namespace Blog\Module\Article\Dto\Repository;

final class ArticleDetailsRepositoryDto
{
    public function __construct(
        private readonly ArticleRepositoryDto $article,
        private readonly string $body,
    ) {
    }

    public function getArticle(): ArticleRepositoryDto
    {
        return $this->article;
    }

    public function getBody(): string
    {
        return $this->body;
    }
}
