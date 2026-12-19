<?php

declare(strict_types=1);

namespace Blog\Http;

final class Request
{
    /** @param array<array-key, mixed> $query */
    public function __construct(
        private readonly ?HttpMethod $method,
        private readonly string $path,
        private readonly array $query,
    ) {
    }

    public function getMethod(): ?HttpMethod
    {
        return $this->method;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getPositiveInt(string $name, int $default): ?int
    {
        $value = filter_var($this->query[$name] ?? $default, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        return false === $value ? null : $value;
    }

    public function getString(string $name): ?string
    {
        $value = $this->query[$name] ?? null;

        return is_string($value) ? $value : null;
    }
}
