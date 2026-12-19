<?php

declare(strict_types=1);

namespace Blog\Http;

enum HttpMethod: string
{
    case Get = 'GET';
    case Head = 'HEAD';
}
