<?php

declare(strict_types=1);

namespace Blog\Module\Blog\Dto\Response;

interface PageResponseDtoInterface
{
    public function getTitle(): string;
}
