<?php

declare(strict_types=1);

namespace WpHttp\Contracts;


interface ErrorResponseContract
{
    public function getStatus(): bool;
    public function getCode(): int;
    public function getMessage(): string;
}
