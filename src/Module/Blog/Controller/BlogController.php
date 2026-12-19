<?php

declare(strict_types=1);

namespace Blog\Module\Blog\Controller;

use Blog\Http\HttpMethod;
use Blog\Http\HttpStatus;
use Blog\Http\Request;
use Blog\Module\Article\Enum\ArticleSort;
use Blog\Module\Blog\Dto\Request\ArticleRequestDto;
use Blog\Module\Blog\Dto\Request\CategoryArticlesRequestDto;
use Blog\Module\Blog\Dto\Response\PageResponseDtoInterface;
use Blog\Module\Blog\Service\BlogApiManageService;
use Smarty\Smarty;

final class BlogController
{
    private const HOME_TEMPLATE = 'home.tpl';
    private const CATEGORY_TEMPLATE = 'category.tpl';
    private const ARTICLE_TEMPLATE = 'article.tpl';
    private const NOT_FOUND_TEMPLATE = '404.tpl';
    private const PAGE_PARAMETER = 'page';
    private const SORT_PARAMETER = 'sort';
    private const DEFAULT_PAGE = 1;
    private const PAGE_TITLE_VARIABLE = 'pageTitle';
    private const RESPONSE_VARIABLE = 'response';
    private const NOT_FOUND_TITLE = 'Страница не найдена';

    public function __construct(
        private readonly BlogApiManageService $blogApiManageService,
        private readonly Smarty $smarty,
    ) {
    }

    public function home(): void
    {
        $this->render(self::HOME_TEMPLATE, $this->blogApiManageService->home());
    }

    public function category(Request $request, int $id): void
    {
        $page = $request->getPositiveInt(self::PAGE_PARAMETER, self::DEFAULT_PAGE);

        if (null === $page) {
            $this->notFound();
            return;
        }

        $sort = ArticleSort::tryFrom($request->getString(self::SORT_PARAMETER) ?? ArticleSort::Date->value)
            ?? ArticleSort::Date;
        $dto = new CategoryArticlesRequestDto($id, $page, $sort);

        $this->render(self::CATEGORY_TEMPLATE, $this->blogApiManageService->category($dto));
    }

    public function article(Request $request, int $id): void
    {
        $dto = new ArticleRequestDto($id, HttpMethod::Get === $request->getMethod());

        $this->render(self::ARTICLE_TEMPLATE, $this->blogApiManageService->article($dto));
    }

    public function notFound(): void
    {
        http_response_code(HttpStatus::NotFound->value);
        $this->smarty->assign(self::PAGE_TITLE_VARIABLE, self::NOT_FOUND_TITLE);
        $this->smarty->display(self::NOT_FOUND_TEMPLATE);
    }

    private function render(string $template, ?PageResponseDtoInterface $response): void
    {
        if (null === $response) {
            $this->notFound();
            return;
        }

        $this->smarty->assign(self::PAGE_TITLE_VARIABLE, $response->getTitle());
        $this->smarty->assign(self::RESPONSE_VARIABLE, $response);
        $this->smarty->display($template);
    }
}
