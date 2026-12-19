<?php

declare(strict_types=1);

use Blog\Database;
use Blog\Http\HttpMethod;
use Blog\Http\HttpStatus;
use Blog\Http\Request;
use Blog\Module\Article\Repository\ArticleRepository;
use Blog\Module\Article\Service\ArticleManageService;
use Blog\Module\Blog\Controller\BlogController;
use Blog\Module\Blog\Service\BlogApiManageService;
use Blog\Module\Category\Repository\CategoryRepository;
use Blog\Module\Category\Service\CategoryManageService;
use Blog\Router;
use Smarty\Smarty;

require dirname(__DIR__) . '/vendor/autoload.php';

$smarty = new Smarty();
$smarty->setTemplateDir(dirname(__DIR__) . '/templates');
$smarty->setCompileDir(dirname(__DIR__) . '/var/compile');
$smarty->setEscapeHtml(true);

try {
    $pdo = Database::connect();

    $articleManageService = new ArticleManageService(new ArticleRepository($pdo));
    $categoryManageService = new CategoryManageService(new CategoryRepository($pdo));
    $blogApiManageService = new BlogApiManageService($articleManageService, $categoryManageService);

    $controller = new BlogController($blogApiManageService, $smarty);
    $router = new Router($controller);

    $method = $_SERVER['REQUEST_METHOD'] ?? null;
    $uri = $_SERVER['REQUEST_URI'] ?? null;

    $router->dispatch(new Request(
        is_string($method) ? HttpMethod::tryFrom($method) : null,
        is_string($uri) ? (string) parse_url($uri, PHP_URL_PATH) : '',
        $_GET,
    ));
} catch (Throwable $exception) {
    error_log((string) $exception);
    http_response_code(HttpStatus::InternalServerError->value);
    echo 'Не удалось загрузить страницу. Попробуйте позже.';
}
