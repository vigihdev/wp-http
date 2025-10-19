<?php

declare(strict_types=1);

namespace WpHttp\Controllers;

use WpHttp\Contracts\ControllerContract;
use WpHttp\Response\AjaxResponse;

abstract class BaseController implements ControllerContract
{
    abstract public function handle(): void;

    protected function success(array $data): void
    {
        AjaxResponse::success(data: $data);
    }

    protected function error(string $message): void
    {
        AjaxResponse::error(message: $message);
    }
}
