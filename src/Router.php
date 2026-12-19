<?php

declare(strict_types=1);

namespace Blog;

use Blog\Http\HttpMethod;
use Blog\Http\HttpStatus;
use Blog\Http\Request;
use Blog\Module\Blog\Controller\BlogController;

final class Router
{
    private const HOME_PATH = '/';
    private const CATEGORY_RESOURCE = 'category';
    private const ARTICLE_RESOURCE = 'article';
    private const RESOURCE_PATTERN = '~^/(?<resource>' . self::CATEGORY_RESOURCE . '|' . self::ARTICLE_RESOURCE
        . ')/(?<id>[1-9][0-9]{0,9})/?$~D';

    public function __construct(private readonly BlogController $controller)
    {
    }

    public function dispatch(Request $request): void
    {
        if (null === $request->getMethod()) {
            http_response_code(HttpStatus::MethodNotAllowed->value);
            header('Allow: ' . implode(', ', array_column(HttpMethod::cases(), 'value')));
            return;
        }

        if (self::HOME_PATH === $request->getPath()) {
            $this->controller->home();
            return;
        }

        if (1 !== preg_match(self::RESOURCE_PATTERN, $request->getPath(), $route)) {
            $this->controller->notFound();
            return;
        }

        $id = (int) $route['id'];

        match ($route['resource']) {
            self::CATEGORY_RESOURCE => $this->controller->category($request, $id),
            self::ARTICLE_RESOURCE => $this->controller->article($request, $id),
        };
    }
}
