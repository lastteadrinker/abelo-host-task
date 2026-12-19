<?php

declare(strict_types=1);

namespace Blog\Module\Article\Enum;

enum ArticleSort: string
{
    case Date = 'date';
    case Views = 'views';
}
