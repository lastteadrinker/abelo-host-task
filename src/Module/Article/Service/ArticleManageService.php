<?php

declare(strict_types=1);

namespace Blog\Module\Article\Service;

use Blog\Module\Article\Contract\ArticleManageServiceInterface;
use Blog\Module\Article\Dto\Repository\ArticleDetailsRepositoryDto;
use Blog\Module\Article\Dto\Result\ArticlePageResultDto;
use Blog\Module\Article\Enum\ArticleSort;
use Blog\Module\Article\Repository\ArticleRepository;
use Generator;

final class ArticleManageService implements ArticleManageServiceInterface
{
    private const HOME_LIMIT = 3;
    private const RELATED_LIMIT = 3;
    private const ARTICLES_PER_PAGE = 6;

    public function __construct(private readonly ArticleRepository $articleRepository)
    {
    }

    public function latestByCategory(): Generator
    {
        return $this->articleRepository->latestByCategory(self::HOME_LIMIT);
    }

    public function findByCategory(int $categoryId, int $page, ArticleSort $sort): ?ArticlePageResultDto
    {
        $total = $this->articleRepository->countByCategory($categoryId);
        $pageCount = max(1, (int) ceil($total / self::ARTICLES_PER_PAGE));

        if ($page < 1 || $page > $pageCount) {
            return null;
        }

        $articles = $this->articleRepository->findByCategory(
            $categoryId,
            $sort,
            self::ARTICLES_PER_PAGE,
            ($page - 1) * self::ARTICLES_PER_PAGE,
        );

        return new ArticlePageResultDto($articles, $total, $pageCount);
    }

    public function view(int $articleId, bool $countView): ?ArticleDetailsRepositoryDto
    {
        if ($countView) {
            $this->articleRepository->incrementViews($articleId);
        }

        return $this->articleRepository->findDetails($articleId);
    }

    public function findRelated(int $articleId): array
    {
        return $this->articleRepository->findRelated($articleId, self::RELATED_LIMIT);
    }
}
