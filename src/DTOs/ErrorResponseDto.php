<?php

declare(strict_types=1);

namespace WpHttp\DTOs;

use WpHttp\Contracts\ErrorResponseContract;

final class ErrorResponseDto implements ErrorResponseContract
{
    public function __construct(
        private readonly string $message,
        private readonly int $code = 500,
        private readonly bool $status = false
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
}
