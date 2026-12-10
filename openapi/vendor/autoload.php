<?php

declare(strict_types=1);

/**
 * 简易 PSR-4 自动加载器（无需 composer）
 *
 * 将命名空间 Shuhuipay\OpenApi\SDK\ 映射到本文件同级的 src/ 目录。
 *
 * 示例脚本（openapi/examples/）通过以下方式引入：
 *   require __DIR__ . '/../vendor/autoload.php';
 *
 * 说明：
 *   - 仅在被显式 require 时生效。
 *   - 若改用 composer，请在项目根执行 composer install，
 *     届时使用项目根 vendor/autoload.php 即可。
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
