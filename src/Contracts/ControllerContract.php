<?php

declare(strict_types=1);

namespace WpHttp\Contracts;

interface ControllerContract
{
    public function handle(): void;
}
