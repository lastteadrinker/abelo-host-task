<?php

declare(strict_types=1);

namespace Blog\Module\Article\Contract;

use Blog\Module\Article\Dto\Repository\ArticleDetailsRepositoryDto;
use Blog\Module\Article\Dto\Repository\ArticleRepositoryDto;
use Blog\Module\Article\Dto\Repository\CategoryArticlesRepositoryDto;
use Blog\Module\Article\Dto\Result\ArticlePageResultDto;
use Blog\Module\Article\Enum\ArticleSort;
use Generator;

interface ArticleManageServiceInterface
{
    /** @return Generator<int, CategoryArticlesRepositoryDto> */
    public function latestByCategory(): Generator;

    public function findByCategory(int $categoryId, int $page, ArticleSort $sort): ?ArticlePageResultDto;

    public function view(int $articleId, bool $countView): ?ArticleDetailsRepositoryDto;

    /** @return list<ArticleRepositoryDto> */
    public function findRelated(int $articleId): array;
}
