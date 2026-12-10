<?php

declare(strict_types=1);

/**
 * 示例 DEMO 公共配置
 *
 * 所有 examples 下的示例脚本统一从此处获取 SDK 配置，
 * 凭证、签名方式、服务地址、子商户号等集中在此修改，无需逐个文件调整。
 *
 * 用法（在示例脚本中）：
 *   require __DIR__ . '/config.php';
 *   $config = new Configuration(sdk_config());          // 默认场景
 *   $config = new Configuration(sdk_config('mobile'));  // 指定场景
 *
 * 新增场景：在 SDK_CONFIGS 中追加一组配置，示例脚本通过 sdk_config('场景名') 引用。
 */

/**
 * 各场景配置
 *
 * @var array<string, array<string, mixed>>
 */
const SDK_CONFIGS = [
    // 默认场景：pem格式私钥（两种格式都支持，二选一即可）
    'default' => [
        'app_id'          => 'YOUR_APP_ID',
        'sign_type'       => 'RSA2',
        'private_key'     => __DIR__ . '/../keys/private_key.pem',
        'domain'          => 'http://www.sh.com',
        'sub_merchant_no' => 'YOUR_SUB_MERCHANT_NO',
    ],

    // txt场景：txt字符串格式私钥（两种格式都支持，二选一即可）
    'txt' => [
        'app_id'          => 'YOUR_APP_ID',
        'sign_type'       => 'RSA2',
        'private_key'     => __DIR__ . '/../keys/private_key.txt',
        'domain'          => 'http://www.sh.com',
        'sub_merchant_no' => 'YOUR_SUB_MERCHANT_NO',
    ],
];

/**
 * 获取 SDK 配置
 *
 * @param string|null $profile 场景名，默认 'default'
 * @return array<string, mixed> Configuration 所需的配置数组
 * @throws InvalidArgumentException 场景未定义时抛出
 */
function sdk_config(?string $profile = null): array
{
    $profile = $profile ?? 'default';

    if (!isset(SDK_CONFIGS[$profile]) || !is_array(SDK_CONFIGS[$profile])) {
        throw new InvalidArgumentException('未定义的 SDK 配置场景：' . $profile);
    }

    return SDK_CONFIGS[$profile];
}
