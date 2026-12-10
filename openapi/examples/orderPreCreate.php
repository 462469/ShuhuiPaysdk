<?php

declare(strict_types=1);

/**
 * 预下单示例
 *
 * 仅支持 paymentMethod = WX_OFFICIAL_ACCOUNT（微信公众号/小程序）。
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
    $result = $orderApi->preCreate([
        'paymentMethod' => 'WX_OFFICIAL_ACCOUNT',
        'orderNo'       => 'SDK_PRE_TEST_' . date('YmdHis'),
        'amount'        => '1.00',
        'subject'       => '预下单测试商品',
        'notifyUrl'     => 'https://api.mf2008c.cn/api/notify/alipay/handle',
        'clientIp'      => '106.37.232.115',
        'appId'         => 'wx1234567890abcdef',
        'openId'        => 'oUpF8uMuAJO_M2pxb1Q9fNjWeS6o',
        'expireMinutes' => 10,
    ]);

    echo "预下单成功：\n";
    print_r($result);
} catch (ApiException $e) {
    echo '预下单失败：' . $e->getMessage() . "\n";
    echo '响应码：' . $e->getResponseCode() . "\n";
}
