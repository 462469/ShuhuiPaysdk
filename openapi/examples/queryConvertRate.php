<?php

declare(strict_types=1);

/**
 * 汇率换算示例
 *
 * 实时汇率换算，fromCode 原币种，toCode 目标币种（默认 CNY），money 金额。
 */

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/config.php';

use Shuhuipay\OpenApi\SDK\Api\QueryApi;
use Shuhuipay\OpenApi\SDK\ApiException;
use Shuhuipay\OpenApi\SDK\Configuration;

$config = new Configuration(sdk_config());

$queryApi = new QueryApi($config);

try {
    $result = $queryApi->convertRate([
        'fromCode' => 'USD',
        'toCode'   => 'CNY',
        'money'    => '100',
    ]);

    echo "换算成功：\n";
    print_r($result);
} catch (ApiException $e) {
    echo '换算失败：' . $e->getMessage() . "\n";
    echo '响应码：' . $e->getResponseCode() . "\n";
}
