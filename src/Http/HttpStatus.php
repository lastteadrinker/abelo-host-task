<?php

declare(strict_types=1);

namespace Blog\Http;

enum HttpStatus: int
{
    case NotFound = 404;
    case MethodNotAllowed = 405;
    case InternalServerError = 500;
}
