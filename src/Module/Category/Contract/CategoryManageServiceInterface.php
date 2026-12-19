<?php

declare(strict_types=1);

namespace Blog\Module\Category\Contract;

use Blog\Module\Category\Dto\Repository\CategoryRepositoryDto;

interface CategoryManageServiceInterface
{
    public function find(int $id): ?CategoryRepositoryDto;

    /** @return array<int, CategoryRepositoryDto> */
    public function findWithArticles(): array;

    /** @return list<CategoryRepositoryDto> */
    public function findByArticle(int $articleId): array;
}
