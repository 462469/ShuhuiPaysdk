<?php

declare(strict_types=1);

/**
 * IP 地址查询示例
 */

// 【临时诊断】开启错误显示，定位 Web 访问异常；定位到真实原因后可移除
ini_set('display_errors', 1);
ini_set('log_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/config.php';

use Shuhuipay\OpenApi\SDK\Api\QueryApi;
use Shuhuipay\OpenApi\SDK\ApiException;
use Shuhuipay\OpenApi\SDK\Configuration;

$config = new Configuration(sdk_config('txt'));
$queryApi = new QueryApi($config);

try {
    $result = $queryApi->ip([
        'ipv4' => '8.8.8.8',
        'type' => 'all',
    ]);

    echo "查询成功：\n";
    print_r($result);
} catch (ApiException $e) {
    echo '查询失败：' . $e->getMessage() . "\n";
    echo '响应码：' . $e->getResponseCode() . "\n";
}
