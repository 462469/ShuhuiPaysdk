<?php

declare(strict_types=1);

/**
 * 手机号归属地查询示例
 *
 * 支持 7 位号段或 11 位完整手机号。
 */

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/config.php';

use Shuhuipay\OpenApi\SDK\Api\QueryApi;
use Shuhuipay\OpenApi\SDK\ApiException;
use Shuhuipay\OpenApi\SDK\Configuration;

$config = new Configuration(sdk_config());

$queryApi = new QueryApi($config);

try {
    $result = $queryApi->mobile([
        'mobile' => '13862051000',
    ]);

    echo "查询成功：\n";
    print_r($result);
} catch (ApiException $e) {
    echo '查询失败：' . $e->getMessage() . "\n";
    echo '响应码：' . $e->getResponseCode() . "\n";
}
