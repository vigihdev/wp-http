<?php

declare(strict_types=1);

namespace WpHttp\DTOs;

use WpHttp\Contracts\SuccessResponseContract;

final class SuccessResponseDto implements SuccessResponseContract
{
    public function __construct(
        private readonly array $data,
        private readonly bool $status = true,
        private readonly int $code = 200,
        private readonly string $message = 'OK',
    ) {}

    public function getStatus(): bool
    {
        return $this->status;
    }

    public function getCode(): int
    {
        return $this->code;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getData(): array
    {
        return $this->data;
    }
}
