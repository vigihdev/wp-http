<?php

declare(strict_types=1);

namespace WpHttp\Response;

final class AjaxResponse
{

    public static function success(mixed $data = [], int $status = 200): void
    {
        wp_send_json_success(['data' => $data], $status);
        wp_die();
    }

    public static function error(string $message, int $code = 400, mixed $extra = []): void
    {
        wp_send_json_error([
            'message' => $message,
            'extra' => $extra,
        ], $code);
        wp_die();
    }
}
