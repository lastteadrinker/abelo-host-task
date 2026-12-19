<?php

declare(strict_types=1);

namespace Blog\Module\Blog\Dto\Response;

use Generator;

final class HomeResponseDto implements PageResponseDtoInterface
{
    private const TITLE = 'Главная';

    /**
     * @param Generator<int, CategorySectionResponseDto> $sections
     */
    public function __construct(
        private readonly Generator $sections,
    ) {
    }

    /** @return Generator<int, CategorySectionResponseDto> */
    public function getSections(): Generator
    {
        return $this->sections;
    }

    public function getTitle(): string
    {
        return self::TITLE;
    }
}
