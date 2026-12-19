<?php

declare(strict_types=1);

namespace Blog\Module\Blog\Dto\Request;

final class ArticleRequestDto
{
    public function __construct(
        private readonly int $id,
        private readonly bool $countView,
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCountView(): bool
    {
        return $this->countView;
    }
}
