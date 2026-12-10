<?php

declare(strict_types=1);

/**
 * 订单查询示例
 */

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/config.php';

use Shuhuipay\OpenApi\SDK\Api\OrderApi;
use Shuhuipay\OpenApi\SDK\ApiException;
use Shuhuipay\OpenApi\SDK\Configuration;
use Shuhuipay\OpenApi\SDK\Model\Request\OrderQueryRequest;

$config = new Configuration(sdk_config());

$orderApi = new OrderApi($config);

try {
    // 使用请求模型（商户订单号查询）
    $request = (new OrderQueryRequest())
        ->setOrderNo('PRE20261113060641');

    
    // // 使用请求模型（平台订单号查询）
    // $request = (new OrderQueryRequest())
    //     ->setTransactionNo('PRE20261113060641');

    $result = $orderApi->query($request);

    echo "查询成功：\n";
    print_r($result);
} catch (ApiException $e) {
    echo '查询失败：' . $e->getMessage() . "\n";
    echo '响应码：' . $e->getResponseCode() . "\n";
}
