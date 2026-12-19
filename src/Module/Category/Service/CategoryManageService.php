<?php

declare(strict_types=1);

namespace Blog\Module\Category\Service;

use Blog\Module\Category\Contract\CategoryManageServiceInterface;
use Blog\Module\Category\Dto\Repository\CategoryRepositoryDto;
use Blog\Module\Category\Repository\CategoryRepository;

final class CategoryManageService implements CategoryManageServiceInterface
{
    public function __construct(private readonly CategoryRepository $categoryRepository)
    {
    }

    public function find(int $id): ?CategoryRepositoryDto
    {
        return $this->categoryRepository->find($id);
    }

    public function findWithArticles(): array
    {
        return $this->categoryRepository->findWithArticles();
    }

    public function findByArticle(int $articleId): array
    {
        return $this->categoryRepository->findByArticle($articleId);
    }
}
