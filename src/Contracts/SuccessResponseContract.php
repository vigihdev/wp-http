<?php

declare(strict_types=1);

namespace WpHttp\Contracts;


interface SuccessResponseContract
{
    public function getStatus(): bool;
    public function getCode(): int;
    public function getMessage(): string;
    public function getData(): array;
}
