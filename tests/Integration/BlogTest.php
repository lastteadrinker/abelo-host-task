<?php

declare(strict_types=1);

namespace Blog\Tests\Integration;

use Blog\Database;
use Blog\Http\HttpMethod;
use Blog\Http\Request;
use Blog\Module\Article\Enum\ArticleSort;
use Blog\Module\Article\Repository\ArticleRepository;
use Blog\Module\Article\Service\ArticleManageService;
use Blog\Module\Blog\Controller\BlogController;
use Blog\Module\Blog\Dto\Request\ArticleRequestDto;
use Blog\Module\Blog\Dto\Request\CategoryArticlesRequestDto;
use Blog\Module\Blog\Dto\Response\ArticleCardResponseDto;
use Blog\Module\Blog\Dto\Response\CategoryItemResponseDto;
use Blog\Module\Blog\Service\BlogApiManageService;
use Blog\Module\Category\Repository\CategoryRepository;
use Blog\Module\Category\Service\CategoryManageService;
use Blog\Router;
use PDO;
use PHPUnit\Framework\TestCase;
use Smarty\Smarty;

final class BlogTest extends TestCase
{
    private PDO $pdo;
    private ArticleManageService $articleManageService;
    private BlogApiManageService $blogApiManageService;

    /** @var array<string, int> */
    private array $categories = [];

    /** @var array<int, int> */
    private array $articles = [];

    protected function setUp(): void
    {
        $this->pdo = Database::connect();
        $this->pdo->beginTransaction();

        $this->articleManageService = new ArticleManageService(new ArticleRepository($this->pdo));
        $categoryManageService = new CategoryManageService(new CategoryRepository($this->pdo));
        $this->blogApiManageService = new BlogApiManageService(
            $this->articleManageService,
            $categoryManageService,
        );

        $this->createFixtures();
    }

    protected function tearDown(): void
    {
        $this->pdo->rollBack();
        http_response_code(200);
    }

    public function testHomeReturnsLatestThreeArticlesPerNonEmptyCategory(): void
    {
        $sections = [];

        foreach ($this->blogApiManageService->home()->getSections() as $section) {
            $sections[$section->getCategory()->getId()] = $section;
        }

        self::assertArrayNotHasKey($this->categories['empty'], $sections);
        self::assertSame($this->ids(8, 7, 6), $this->articleIds($sections[$this->categories['main']]->getArticles()));
        self::assertSame($this->ids(9, 3, 2), $this->articleIds($sections[$this->categories['extra']]->getArticles()));
    }

    public function testDateAndViewsSortingWithPagination(): void
    {
        $categoryId = $this->categories['main'];

        $datePage = $this->blogApiManageService->category(new CategoryArticlesRequestDto($categoryId, 1, ArticleSort::Date));
        $dateNext = $this->blogApiManageService->category(new CategoryArticlesRequestDto($categoryId, 2, ArticleSort::Date));
        self::assertNotNull($datePage);
        self::assertNotNull($dateNext);
        self::assertSame(8, $datePage->getTotal());
        self::assertSame(2, $datePage->getPageCount());
        self::assertSame($this->ids(8, 7, 6, 5, 4, 3), $this->articleIds($datePage->getArticles()));
        self::assertSame($this->ids(2, 1), $this->articleIds($dateNext->getArticles()));

        $viewsPage = $this->blogApiManageService->category(new CategoryArticlesRequestDto($categoryId, 1, ArticleSort::Views));
        $viewsNext = $this->blogApiManageService->category(new CategoryArticlesRequestDto($categoryId, 2, ArticleSort::Views));
        self::assertNotNull($viewsPage);
        self::assertNotNull($viewsNext);
        self::assertSame($this->ids(5, 6, 2, 3, 1, 4), $this->articleIds($viewsPage->getArticles()));
        self::assertSame($this->ids(8, 7), $this->articleIds($viewsNext->getArticles()));
    }

    public function testMissingCategoryAndPageBounds(): void
    {
        $empty = $this->blogApiManageService->category(
            new CategoryArticlesRequestDto($this->categories['empty'], 1, ArticleSort::Date),
        );

        self::assertNotNull($empty);
        self::assertSame(0, $empty->getTotal());
        self::assertSame([], $empty->getArticles());
        self::assertSame(1, $empty->getPageCount());

        self::assertNull($this->blogApiManageService->category(
            new CategoryArticlesRequestDto($this->categories['empty'], 2, ArticleSort::Date),
        ));
        self::assertNull($this->blogApiManageService->category(
            new CategoryArticlesRequestDto($this->categories['main'], 0, ArticleSort::Date),
        ));
        self::assertNull($this->blogApiManageService->category(
            new CategoryArticlesRequestDto($this->categories['main'] + 100000, 1, ArticleSort::Date),
        ));
    }

    public function testArticleCategoriesRelatedOrderAndViewCounter(): void
    {
        $id = $this->articles[2];
        $repositoryResult = $this->articleManageService->view($id, false);
        self::assertNotNull($repositoryResult);
        self::assertSame($id, $repositoryResult->getArticle()->getId());

        $before = $this->blogApiManageService->article(new ArticleRequestDto($id, false));
        $after = $this->blogApiManageService->article(new ArticleRequestDto($id, true));
        $again = $this->blogApiManageService->article(new ArticleRequestDto($id, false));

        self::assertNotNull($before);
        self::assertNotNull($after);
        self::assertNotNull($again);
        self::assertSame(80, $before->getArticle()->getViews());
        self::assertSame(81, $after->getArticle()->getViews());
        self::assertSame(81, $again->getArticle()->getViews());
        self::assertSame(['First paragraph.', 'Second paragraph.'], $after->getParagraphs());
        self::assertEqualsCanonicalizing(
            [$this->categories['main'], $this->categories['extra']],
            array_map(static fn (CategoryItemResponseDto $category): int => $category->getId(), $after->getCategories()),
        );
        self::assertSame($this->ids(3, 9, 8), $this->articleIds($after->getRelated()));
        self::assertNull($this->blogApiManageService->article(new ArticleRequestDto($id + 100000, true)));
    }

    public function testAbandonedGeneratorReleasesMysqlCursor(): void
    {
        $sections = $this->articleManageService->latestByCategory();
        self::assertTrue($sections->valid());
        unset($sections);

        $article = $this->articleManageService->view($this->articles[1], false);
        self::assertNotNull($article);
    }

    public function testRouterAndSmartyEscapeArticleContent(): void
    {
        $smarty = new Smarty();
        $smarty->setTemplateDir(dirname(__DIR__, 2) . '/templates');
        $smarty->setCompileDir(dirname(__DIR__, 2) . '/var/compile');
        $smarty->setEscapeHtml(true);
        $router = new Router(new BlogController($this->blogApiManageService, $smarty));

        $html = $this->render($router, new Request(HttpMethod::Head, '/article/' . $this->articles[1], []));
        self::assertSame(200, http_response_code());
        self::assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
        self::assertStringNotContainsString('<script>alert(1)</script>', $html);

        $path = '/category/' . $this->categories['main'];
        $html = $this->render($router, new Request(HttpMethod::Get, $path, ['page' => '2', 'sort' => 'views']));
        self::assertSame(200, http_response_code());
        self::assertStringContainsString('aria-current="page">2', $html);

        $html = $this->render($router, new Request(HttpMethod::Get, $path, ['page' => ['2']]));
        self::assertSame(404, http_response_code());
        self::assertStringContainsString('Страница не найдена', $html);
    }

    private function render(Router $router, Request $request): string
    {
        http_response_code(200);
        ob_start();

        try {
            $router->dispatch($request);
            return (string) ob_get_contents();
        } finally {
            ob_end_clean();
        }
    }

    /**
     * @param list<ArticleCardResponseDto> $articles
     *
     * @return list<int>
     */
    private function articleIds(array $articles): array
    {
        return array_map(static fn (ArticleCardResponseDto $article): int => $article->getId(), $articles);
    }

    /** @return list<int> */
    private function ids(int ...$numbers): array
    {
        return array_values(array_map(fn (int $number): int => $this->articles[$number], $numbers));
    }

    private function createFixtures(): void
    {
        $insertCategory = $this->pdo->prepare('INSERT INTO categories (name, description) VALUES (?, ?)');
        foreach (['main', 'extra', 'empty'] as $name) {
            $insertCategory->execute(['Test category ' . $name, 'Category description']);
            $this->categories[$name] = (int) $this->pdo->lastInsertId();
        }

        $fixtures = [
            1 => [1, 30, ['main']],
            2 => [2, 80, ['main', 'extra']],
            3 => [3, 50, ['main', 'extra']],
            4 => [4, 20, ['main']],
            5 => [5, 100, ['main']],
            6 => [6, 80, ['main']],
            7 => [7, 10, ['main']],
            8 => [7, 10, ['main']],
            9 => [9, 90, ['extra']],
        ];

        $insertArticle = $this->pdo->prepare(<<<'SQL'
            INSERT INTO articles (slug, image, title, description, body, published_at, views)
            VALUES (?, ?, ?, ?, ?, ?, ?)
            SQL);
        $insertRelation = $this->pdo->prepare('INSERT INTO article_category (article_id, category_id) VALUES (?, ?)');

        foreach ($fixtures as $number => [$day, $views, $categories]) {
            $insertArticle->execute([
                'test-article-' . $number,
                '/assets/images/home.jpg',
                1 === $number ? '<script>alert(1)</script>' : 'Article ' . $number,
                'Article description',
                1 === $number ? '<script>alert(1)</script>' : "First paragraph.\n\nSecond paragraph.",
                sprintf('2025-01-%02d 12:00:00', $day),
                $views,
            ]);

            $id = (int) $this->pdo->lastInsertId();
            $this->articles[$number] = $id;
            foreach ($categories as $category) {
                $insertRelation->execute([$id, $this->categories[$category]]);
            }
        }
    }
}
