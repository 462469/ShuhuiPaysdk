<?php

declare(strict_types=1);

/**
 * 创建退款示例
 */

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/config.php';

use Shuhuipay\OpenApi\SDK\Api\RefundApi;
use Shuhuipay\OpenApi\SDK\ApiException;
use Shuhuipay\OpenApi\SDK\Configuration;

$config = new Configuration(sdk_config());

$refundApi = new RefundApi($config);

try {
    $result = $refundApi->create([
        'refundNo'       => 'SDK_RF_' . date('YmdHis'),
        'transactionNo'  => 'SHPAY202611131403469414594',
        'refundAmount'   => '1.00',
        'clientIp'       => '106.37.232.115',
        'notifyUrl'      => 'https://merchant.com/refund-notify',
        'remark'         => '用户取消订单',
    ]);

    echo "退款发起成功：\n";
    print_r($result);
} catch (ApiException $e) {
    echo '退款失败：' . $e->getMessage() . "\n";
    echo '响应码：' . $e->getResponseCode() . "\n";
}
