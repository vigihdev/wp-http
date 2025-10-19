<?php

declare(strict_types=1);

namespace WpHttp\Dispatcher;

use WpHttp\Contracts\ControllerContract;

final class AjaxDispatcher
{
    /**
     * Registers multiple ajax handlers.
     *
     * @param array<string, class-string<ControllerContract>> $controllers
     */
    public static function register(array $controllers): void
    {
        foreach ($controllers as $action => $controllerClass) {
            $instance = new $controllerClass();

            if (!$instance instanceof ControllerContract) {
                continue;
            }

            add_action("wp_ajax_{$action}", [$instance, 'handle']);
            add_action("wp_ajax_nopriv_{$action}", [$instance, 'handle']);
        }
    }
}
