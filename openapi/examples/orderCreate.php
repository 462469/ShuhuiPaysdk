<?php

declare(strict_types=1);

/**
 * 统一下单示例
 *
 * 运行前请修改下方配置项。
 */

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/config.php';

use Shuhuipay\OpenApi\SDK\Api\OrderApi;
use Shuhuipay\OpenApi\SDK\ApiException;
use Shuhuipay\OpenApi\SDK\Configuration;

$config = new Configuration(sdk_config());

$orderApi = new OrderApi($config);

try {
    $result = $orderApi->create([
        'paymentMethod' => 'WECHAT_NATIVE',
        'orderNo'       => 'SDK_TEST_' . date('YmdHis'),
        'amount'        => '1.00',
        'subject'       => '测试商品',
        'notifyUrl'     => 'https://api.mf2008c.cn/api/notify/alipay/handle',
        'clientIp'      => '106.37.232.115',
        'expireMinutes' => 10,
        'needCode'      => 1,
    ]);

    echo "下单成功：\n";
    print_r($result);
} catch (ApiException $e) {
    echo '下单失败：' . $e->getMessage() . "\n";
    echo '响应码：' . $e->getResponseCode() . "\n";
}
