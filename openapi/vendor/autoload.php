<?php

declare(strict_types=1);

/**
 * 简易 PSR-4 自动加载器（无需 composer）
 *
 * 映射命名空间 Shuhuipay\OpenApi\SDK\ -> WWW/Ip/openapi/src/
 *
 * 供 openapi/examples/ 下的示例脚本通过
 *   require __DIR__ . '/../../../vendor/autoload.php';
 * 引入。本文件位于 WWW/vendor/，故 SDK 源码路径为 dirname(__DIR__)/Ip/openapi/src。
 *
 * 说明：
 *   - 仅在被显式 require 时生效，不影响 WWW 根下其他站点。
 *   - 若日后改用 composer，请在 WWW/Ip 下执行 composer install，
 *     届时需将 examples 引入路径调整为 ../../vendor/autoload.php（项目根 vendor）。
 */

spl_autoload_register(function (string $class): void {
    $prefix = 'Shuhuipay\\OpenApi\\SDK\\';

    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = dirname(__DIR__) . '/src/' . $relative . '.php';

    if (is_file($file)) {
        require $file;
    }
});
