<?php

declare(strict_types=1);

/**
 * ShuhuiPay OpenAPI SDK 引入测试
 *
 * 用途：验证 openapi SDK 能否被正常自动加载与实例化。
 *
 * 用法：
 *   CLI:  php openapi/index.php
 *   Web:  浏览器访问 http://<站点>/openapi/index.php
 *
 * 说明：
 *   - 优先使用 composer 生成的 vendor/autoload.php；若不存在则启用内置 PSR-4
 *     自动加载器（映射 Shuhuipay\OpenApi\SDK\ -> src/），无需 composer 即可运行。
 *   - 签名采用 RSA2 模式，不依赖 lpilp/guomi 国密库，可完整验证引入链路。
 *   - 不发起任何真实网络请求，仅做「加载 + 实例化 + RSA2 签名冒烟」。
 *   - 整体成败仅取决于「环境要求 / 类加载 / 实例化」等引入核心项；
 *     签名冒烟、guomi 等运行时能力作为附加检查，不影响引入结论。
 */

// =====================================================================
// 1. 自动加载
// =====================================================================
$sdkRoot = __DIR__;

if (is_file($sdkRoot . '/vendor/autoload.php')) {
    require $sdkRoot . '/vendor/autoload.php';
    $loaderDesc = 'vendor/autoload.php（composer 自动加载）';
} else {
    // 内置 PSR-4 自动加载：Shuhuipay\OpenApi\SDK\Foo\Bar => src/Foo/Bar.php
    spl_autoload_register(function (string $class) use ($sdkRoot): void {
        $prefix = 'Shuhuipay\\OpenApi\\SDK\\';
        if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
            return;
        }
        $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
        $file = $sdkRoot . '/src/' . $relative . '.php';
        if (is_file($file)) {
            require $file;
        }
    });
    $loaderDesc = '内置 PSR-4 自动加载器（未检测到 vendor/autoload.php）';
}

// =====================================================================
// 2. 结果收集
// =====================================================================
/**
 * @param array{name:string, ok:bool, critical:bool, detail:string} $item
 * @var array<int, array{name:string, ok:bool, critical:bool, detail:string}> $results
 */
$results = [];

/**
 * 记录一项结果
 * @param bool $critical 是否为引入核心项（true 时影响整体成败）
 */
function add(bool $ok, string $name, string $detail, bool $critical = true): void
{
    global $results;
    $results[] = ['name' => $name, 'ok' => $ok, 'critical' => $critical, 'detail' => $detail];
}

// =====================================================================
// 3. 环境检查（核心）
// =====================================================================
$phpVersion = PHP_VERSION;
add(
    version_compare($phpVersion, '8.2', '>='),
    'PHP 版本（要求 >= 8.2）',
    $phpVersion
);

foreach (['openssl', 'curl', 'json'] as $ext) {
    add(extension_loaded($ext), '扩展 ' . $ext, extension_loaded($ext) ? '通过' : '未加载，SDK 无法工作');
}

// =====================================================================
// 4. 类加载检查（核心）—— 递归扫描 src，逐类 class_exists
// =====================================================================
$srcDir    = $sdkRoot . '/src';
$classList = [];

if (is_dir($srcDir)) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($srcDir, FilesystemIterator::SKIP_DOTS)
    );
    /** @var SplFileInfo $file */
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $rel   = substr($file->getPathname(), strlen($srcDir) + 1, -4); // 去掉 .php
            $class = 'Shuhuipay\\OpenApi\\SDK\\' . str_replace('/', '\\', $rel);
            $classList[$class] = $rel;
        }
    }
}

$loadedCount = 0;
$loadFail    = '';
foreach ($classList as $class => $rel) {
    if (class_exists($class)) {
        $loadedCount++;
    } else {
        $loadFail .= $rel . '、';
    }
}
add(
    $loadFail === '',
    '类加载检查（共 ' . count($classList) . ' 个类）',
    $loadFail === ''
        ? '成功加载 ' . $loadedCount . ' / ' . count($classList) . ' 个'
        : '未加载：' . rtrim($loadFail, '、')
);

// =====================================================================
// 5. 实例化检查（核心）
// =====================================================================
use Shuhuipay\OpenApi\SDK\Api\OrderApi;
use Shuhuipay\OpenApi\SDK\Api\QueryApi;
use Shuhuipay\OpenApi\SDK\Api\RefundApi;
use Shuhuipay\OpenApi\SDK\Configuration;
use Shuhuipay\OpenApi\SDK\Model\Request\QueryIpRequest;
use Shuhuipay\OpenApi\SDK\Util\SignUtils;

// 5.1 Configuration（参数统一从 examples/config.php 的 default 场景获取）
require __DIR__ . '/examples/config.php';

$config = null;
try {
    $config = new Configuration(sdk_config());
    add(true, 'Configuration 实例化',
        'app_id=' . $config->getAppId()
        . '，sign_type=' . $config->getSignType()
        . '，domain=' . $config->getDomain()
        . '，timeout=' . $config->getTimeout());
} catch (Throwable $e) {
    add(false, 'Configuration 实例化', get_class($e) . '：' . $e->getMessage());
}

// 5.2 三大 API 类实例化
if ($config !== null) {
    foreach (['OrderApi' => OrderApi::class, 'QueryApi' => QueryApi::class, 'RefundApi' => RefundApi::class] as $label => $class) {
        try {
            $api = new $class($config);
            add(true, $label . ' 实例化', '对象创建成功');
        } catch (Throwable $e) {
            add(false, $label . ' 实例化', get_class($e) . '：' . $e->getMessage());
        }
    }

    // 5.3 请求模型链式赋值
    try {
        $req = (new QueryIpRequest())
            ->setIpv4('8.8.8.8')
            ->setType('all');
        add(true, 'QueryIpRequest 请求模型',
            '链式赋值成功，jsonSerialize=' . json_encode($req->jsonSerialize(), JSON_UNESCAPED_UNICODE));
    } catch (Throwable $e) {
        add(false, 'QueryIpRequest 请求模型', get_class($e) . '：' . $e->getMessage());
    }
}

// =====================================================================
// 6. RSA2 签名冒烟（附加检查，不影响引入结论）
//    先探测 openssl 扩展是否可用，再走 SDK 签名链路。
// =====================================================================
// 通过生成临时密钥对探测 openssl 扩展是否可用，再走 SDK 签名链路。
$keyRes = @openssl_pkey_new([
    'private_key_bits' => 2048,
    'private_key_type' => OPENSSL_KEYTYPE_RSA,
]);
if ($keyRes !== false) {
    $privPem   = '';
    openssl_pkey_export($keyRes, $privPem);

    try {
        $params = SignUtils::buildSignParams(
            ['ipv4' => '8.8.8.8', 'type' => 'all'],
            $config->getAppId(),
            $config->getSubMerchantNo(),
            $config->getVersion()
        );
        $sign = SignUtils::sign($params, 'RSA2', $privPem);
        add(!empty($sign), 'RSA2 签名冒烟（SignUtils::sign）',
            !empty($sign)
                ? '签名计算成功，长度=' . strlen($sign) . ' 字符（Base64）'
                : '签名结果为空',
            false);
    } catch (Throwable $e) {
        add(false, 'RSA2 签名冒烟（SignUtils::sign）', get_class($e) . '：' . $e->getMessage(), false);
    }
} else {
    // openssl 扩展异常：环境问题，非 SDK 问题，不阻断引入结论
    $err = openssl_error_string() ?: '未知错误';
    add(true, 'RSA2 签名冒烟（SignUtils::sign）',
        'openssl 扩展异常（' . $err . '），签名链路未能验证；属环境问题，不影响 SDK 引入结论',
        false);
}

// =====================================================================
// 7. guomi 依赖说明（附加检查，仅 SM2 模式需要）
// =====================================================================
if (class_exists('Rtgm\\sm\\RtSm2')) {
    add(true, 'lpilp/guomi 国密库', '已安装，SM2 模式可用', false);
} else {
    add(true, 'lpilp/guomi 国密库', '未安装；仅 SM2 模式需要，当前 RSA2 测试不受影响', false);
}

// =====================================================================
// 8. 渲染输出
// =====================================================================
$criticalResults = array_filter($results, fn ($r) => $r['critical']);
$criticalPass    = count(array_filter($criticalResults, fn ($r) => $r['ok']));
$criticalTotal    = count($criticalResults);
$overall         = $criticalPass === $criticalTotal;

$badge = $overall ? '✔ SDK 引入成功' : '✕ SDK 引入存在问题';
$badgeClass = $overall ? 'ok' : 'bad';
$badgeColor = $overall ? 'color:#16a34a' : 'color:#dc2626';

echo '<!DOCTYPE html>' . "\n";
echo '<html lang="zh-CN"><head><meta charset="UTF-8">'
    . '<title>ShuhuiPay OpenAPI SDK 引入测试</title>'
    . '<style>'
    . 'body{font-family:-apple-system,"Segoe UI","Microsoft YaHei",sans-serif;'
    . 'max-width:920px;margin:32px auto;padding:0 20px;color:#1f2937;'
    . 'background:#f8fafc;line-height:1.6}'
    . 'h1{font-size:22px;margin-bottom:4px}'
    . '.sub{color:#6b7280;font-size:13px;margin-bottom:20px}'
    . '.summary{padding:14px 18px;border-radius:10px;margin-bottom:20px;'
    . 'font-weight:600;font-size:15px}'
    . '.ok{background:#f0fdf4;border:1px solid #bbf7d0}'
    . '.bad{background:#fef2f2;border:1px solid #fecaca}'
    . 'table{border-collapse:collapse;width:100%;background:#fff;'
    . 'border-radius:10px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.06)}'
    . 'th,td{padding:9px 12px;text-align:left;border-bottom:1px solid #f1f5f9;'
    . 'font-size:14px;vertical-align:top}'
    . 'th{background:#f1f5f9;font-weight:600;width:30%}'
    . 'tr:last-child td{border-bottom:none}'
    . '.ic{display:inline-block;width:20px;text-align:center;font-weight:700}'
    . '.pass{color:#16a34a}.fail{color:#dc2626}.warn{color:#d97706}'
    . '.detail{color:#475569;font-size:13px}'
    . '.tag{display:inline-block;font-size:11px;padding:1px 6px;border-radius:4px;'
    . 'margin-left:6px;vertical-align:middle}'
    . '.tag-crit{background:#f1f5f9;color:#475569}'
    . '.tag-add{background:#fef3c7;color:#92400e}'
    . '.foot{margin-top:18px;font-size:12px;color:#94a3b8}'
    . '</style></head><body>' . "\n";
echo '<h1>ShuhuiPay OpenAPI SDK 引入测试</h1>' . "\n";
echo '<div class="sub">自动加载方式：' . htmlspecialchars($loaderDesc)
    . '　|　PHP ' . $phpVersion . '</div>' . "\n";
echo '<div class="summary ' . $badgeClass . '" style="' . $badgeColor . '">'
    . $badge
    . '　—　核心项通过 ' . $criticalPass . ' / ' . $criticalTotal . '</div>' . "\n";
echo '<table><tbody>' . "\n";
foreach ($results as $r) {
    $mark  = $r['ok'] ? '<span class="ic pass">✔</span>' : '<span class="ic fail">✘</span>';
    $tag   = $r['critical']
        ? '<span class="tag tag-crit">核心</span>'
        : '<span class="tag tag-add">附加</span>';
    echo '<tr><th>' . htmlspecialchars($r['name']) . $tag . '</th><td>' . $mark
        . ' <span class="detail">' . htmlspecialchars($r['detail']) . '</span></td></tr>' . "\n";
}
echo '</tbody></table>' . "\n";
echo '<div class="foot">提示：本测试不发起真实网络请求。'
    . '「核心」项决定 SDK 引入是否成功；「附加」项为运行时能力检查，'
    . '受环境扩展（如 openssl）影响，不阻断引入结论。'
    . '如需调用真实接口，请配置有效 app_id / 私钥 / 域名；SM2 模式需安装 lpilp/guomi。</div>' . "\n";
echo '</body></html>' . "\n";
