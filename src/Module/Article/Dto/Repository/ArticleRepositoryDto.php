<?php

declare(strict_types=1);

namespace Blog\Module\Article\Dto\Repository;

final class ArticleRepositoryDto
{
    public function __construct(
        private readonly int $id,
        private readonly string $image,
        private readonly string $title,
        private readonly string $description,
        private readonly string $publishedAt,
        private readonly int|string $views,
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getImage(): string
    {
        return $this->image;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPublishedAt(): string
    {
        return $this->publishedAt;
    }

    public function getViews(): int|string
    {
        return $this->views;
    }
}
