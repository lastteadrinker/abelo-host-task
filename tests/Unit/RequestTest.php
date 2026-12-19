<?php

declare(strict_types=1);

namespace Blog\Tests\Unit;

use Blog\Http\HttpMethod;
use Blog\Http\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RequestTest extends TestCase
{
    #[DataProvider('pageValues')]
    public function testPositiveIntegerQuery(mixed $value, ?int $expected): void
    {
        $request = new Request(HttpMethod::Get, '/', ['page' => $value]);

        self::assertSame($expected, $request->getPositiveInt('page', 1));
    }

    /** @return iterable<string, array{mixed, ?int}> */
    public static function pageValues(): iterable
    {
        yield 'valid' => ['2', 2];
        yield 'zero' => ['0', null];
        yield 'negative' => ['-1', null];
        yield 'decimal' => ['1.5', null];
        yield 'array' => [['1'], null];
        yield 'overflow' => ['9999999999999999999999', null];
    }

    public function testAbsentAndArrayParameters(): void
    {
        $request = new Request(HttpMethod::Head, '/category/1', ['sort' => ['views']]);

        self::assertSame(HttpMethod::Head, $request->getMethod());
        self::assertSame('/category/1', $request->getPath());
        self::assertSame(1, $request->getPositiveInt('page', 1));
        self::assertNull($request->getString('sort'));
        self::assertNull($request->getString('missing'));

        $request = new Request(HttpMethod::Get, '/', ['sort' => 'views']);
        self::assertSame('views', $request->getString('sort'));
    }
}
