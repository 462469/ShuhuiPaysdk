<?php

declare(strict_types=1);

/**
 * 退款查询示例
 *
 * refundTransactionNo 与 refundNo 二选一。
 */

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/config.php';

use Shuhuipay\OpenApi\SDK\Api\RefundApi;
use Shuhuipay\OpenApi\SDK\ApiException;
use Shuhuipay\OpenApi\SDK\Configuration;

$config = new Configuration(sdk_config());

$refundApi = new RefundApi($config);

try {
    $result = $refundApi->query([
        'refundTransactionNo' => 'SHRF20261026145432471828',        // 平台退款单号，优先
        'refundNo' => 'SHRFTEST202610110000003',                   // 商户退款单号
    ]);

    echo "查询成功：\n";
    print_r($result);
} catch (ApiException $e) {
    echo '查询失败：' . $e->getMessage() . "\n";
    echo '响应码：' . $e->getResponseCode() . "\n";
}
