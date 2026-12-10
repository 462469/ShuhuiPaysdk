<?php

declare(strict_types=1);

/**
 * 重发异步通知示例
 *
 * 对已支付成功的订单，重发支付成功回调通知给商户的 notifyUrl。
 * transactionNo 与 orderNo 二选一。
 */

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/config.php';

use Shuhuipay\OpenApi\SDK\Api\OrderApi;
use Shuhuipay\OpenApi\SDK\ApiException;
use Shuhuipay\OpenApi\SDK\Configuration;
use Shuhuipay\OpenApi\SDK\Model\Request\OrderNotifyRequest;

$config = new Configuration(sdk_config());

$orderApi = new OrderApi($config);

try {
    // 使用请求模型（也可传数组）
    $request = (new OrderNotifyRequest())
        ->setTransactionNo('SHPAY202611131403469414594');

    $result = $orderApi->notify($request);

    echo "通知重发成功：\n";
    print_r($result);
} catch (ApiException $e) {
    echo '通知重发失败：' . $e->getMessage() . "\n";
    echo '响应码：' . $e->getResponseCode() . "\n";
}
