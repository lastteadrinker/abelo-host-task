<?php

declare(strict_types=1);

namespace Blog\Module\Blog\Service;

use Blog\Module\Article\Contract\ArticleManageServiceInterface;
use Blog\Module\Article\Dto\Repository\ArticleRepositoryDto;
use Blog\Module\Blog\Dto\Request\ArticleRequestDto;
use Blog\Module\Blog\Dto\Request\CategoryArticlesRequestDto;
use Blog\Module\Blog\Dto\Response\ArticleCardResponseDto;
use Blog\Module\Blog\Dto\Response\ArticleResponseDto;
use Blog\Module\Blog\Dto\Response\CategoryItemResponseDto;
use Blog\Module\Blog\Dto\Response\CategoryResponseDto;
use Blog\Module\Blog\Dto\Response\CategorySectionResponseDto;
use Blog\Module\Blog\Dto\Response\HomeResponseDto;
use Blog\Module\Category\Contract\CategoryManageServiceInterface;
use Blog\Module\Category\Dto\Repository\CategoryRepositoryDto;
use Generator;
use RuntimeException;

final class BlogApiManageService
{
    private const PAGINATION_RADIUS = 2;
    private const PARAGRAPH_SEPARATOR = '/\R{2,}/u';

    public function __construct(
        private readonly ArticleManageServiceInterface $articleManageService,
        private readonly CategoryManageServiceInterface $categoryManageService,
    ) {
    }

    public function home(): HomeResponseDto
    {
        return new HomeResponseDto($this->sections());
    }

    public function category(CategoryArticlesRequestDto $request): ?CategoryResponseDto
    {
        $category = $this->categoryManageService->find($request->getCategoryId());

        if (null === $category) {
            return null;
        }

        $result = $this->articleManageService->findByCategory(
            $request->getCategoryId(),
            $request->getPage(),
            $request->getSort(),
        );

        if (null === $result) {
            return null;
        }

        $page = $request->getPage();
        $pageCount = $result->getPageCount();

        return new CategoryResponseDto(
            $this->mapCategory($category),
            array_map($this->mapArticle(...), $result->getArticles()),
            $request->getSort(),
            $page,
            $result->getTotal(),
            $pageCount,
            max(1, $page - self::PAGINATION_RADIUS),
            min($pageCount, $page + self::PAGINATION_RADIUS),
        );
    }

    public function article(ArticleRequestDto $request): ?ArticleResponseDto
    {
        $details = $this->articleManageService->view($request->getId(), $request->getCountView());

        if (null === $details) {
            return null;
        }

        $article = $details->getArticle();
        $id = $article->getId();
        $paragraphs = preg_split(self::PARAGRAPH_SEPARATOR, trim($details->getBody()), -1, PREG_SPLIT_NO_EMPTY);

        if (false === $paragraphs) {
            throw new RuntimeException('Unable to split article body into paragraphs.');
        }

        return new ArticleResponseDto(
            $this->mapArticle($article),
            array_map($this->mapCategory(...), $this->categoryManageService->findByArticle($id)),
            array_map($this->mapArticle(...), $this->articleManageService->findRelated($id)),
            $paragraphs,
        );
    }

    /** @return Generator<int, CategorySectionResponseDto> */
    private function sections(): Generator
    {
        $categories = $this->categoryManageService->findWithArticles();

        foreach ($this->articleManageService->latestByCategory() as $section) {
            $category = $categories[$section->getCategoryId()] ?? null;

            if (null !== $category) {
                yield new CategorySectionResponseDto(
                    $this->mapCategory($category),
                    array_map($this->mapArticle(...), $section->getArticles()),
                );
            }
        }
    }

    private function mapArticle(ArticleRepositoryDto $article): ArticleCardResponseDto
    {
        return new ArticleCardResponseDto(
            $article->getId(),
            $article->getImage(),
            $article->getTitle(),
            $article->getDescription(),
            $article->getPublishedAt(),
            $article->getViews(),
        );
    }

    private function mapCategory(CategoryRepositoryDto $category): CategoryItemResponseDto
    {
        return new CategoryItemResponseDto($category->getId(), $category->getName(), $category->getDescription());
    }
}
