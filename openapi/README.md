# ShuhuiPay OpenAPI SDK

ShuhuiPay OpenAPI 客户端 SDK，封装订单、退款、查询类接口，自动完成签名、请求与响应解析，便于第三方系统快速集成。

## 环境要求

- PHP >= 8.2
- 扩展：`openssl`、`curl`、`json`
- SM2 签名依赖 `lpilp/guomi`（国密库，仅 SM2 模式需要）

## 安装与引入

SDK 源码位于 `openapi/src/`，命名空间为 `Shuhuipay\OpenApi\SDK\`，遵循 PSR-4 自动加载。

### 方式一：内置 PSR-4 加载器（当前环境默认）

当前环境未安装 composer，通过位于 `WWW/vendor/autoload.php` 的内置 PSR-4 自动加载器引入，将 `Shuhuipay\OpenApi\SDK\` 映射到 `openapi/src/`：

```php
require __DIR__ . '/../../../vendor/autoload.php';
```

> `examples/` 下的示例脚本已默认使用该方式（由 `examples/` 上三级指向 `WWW/vendor/autoload.php`），无需额外配置。

### 方式二：composer（标准项目）

在项目根 `composer.json` 中配置 PSR-4：

```json
{
    "autoload": {
        "psr-4": {
            "Shuhuipay\\OpenApi\\SDK\\": "openapi/src/"
        }
    }
}
```

执行 `composer dump-autoload` 生成自动加载文件，之后在代码中通过 `vendor/autoload.php` 引入即可。

## 配置

### 直接构造

初始化 `Configuration`，传入应用凭证与服务地址：

```php
use Shuhuipay\OpenApi\SDK\Configuration;

$config = new Configuration([
    'app_id'          => 'YOUR_APP_ID',   // 平台应用ID
    'sign_type'       => 'RSA2',                      // 签名类型 RSA2 | SM2
    'private_key'     => __DIR__ . '/../keys/private_key.pem', // 私钥文件路径（RSA2 为 PEM，SM2 为十六进制）
    'domain'          => 'http://www.sh.com',         // 服务域名（由服务商提供）
    'sub_merchant_no' => 'YOUR_SUB_MERCHANT_NO',            // 默认子商户编号（可选）
    'timeout'         => 30,                          // 请求超时秒数（可选，默认 30）
    'version'         => '1.0',                       // 接口版本号（可选）
]);
```

> `private_key` 可传文件路径或密钥内容本身；传路径时 SDK 会自动读取文件。SDK 兼容 PEM 带头尾与纯 Base64 两种私钥，并对 Windows CRLF / 旧 Mac CR 换行符自动归一化，避免因换行符导致的「无效的私钥」。

### 公共配置（examples/config.php）

`examples/` 下的示例脚本统一从 [examples/config.php](examples/config.php) 获取配置，凭证、签名方式、服务地址等集中管理，便于修改与调度：

```php
require __DIR__ . '/config.php';

// 默认场景（PEM 私钥）
$config = new Configuration(sdk_config());

// 指定场景（纯 Base64 私钥）
$config = new Configuration(sdk_config('txt'));
```

`config.php` 内置两个场景，可在 `SDK_CONFIGS` 中按需增改：

| 场景 | 私钥 | 说明 |
|------|------|------|
| `default` | `keys/private_key.pem` | PEM 格式私钥（带头尾） |
| `txt` | `keys/private_key.txt` | 纯 Base64 私钥（无头尾） |

新增场景时，在 `SDK_CONFIGS` 中追加一组配置，示例脚本通过 `sdk_config('场景名')` 引用即可。

## 签名机制

SDK 自动按服务端规则完成签名，无需手动处理：

1. **公共参数**：`appId`、`bizContent`、`contentHash`、`nonce`、`timestamp`，以及可选的 `subMerchantNo`、`version`。
2. **contentHash**：对 `bizContent` 去除控制字符 + HTML 实体解码后取 SHA256。
3. **签名原文**：除 `sign` 外的公共参数按参数名升序排序，以 `JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES` 序列化。
4. **签名计算**：
   - `RSA2`：`openssl_sign` + SHA256，结果 Base64 编码。
   - `SM2`：标准国密 SM2（SM3 摘要），结果 Base64 编码。

> 私钥在签名前由 `CryptoUtils` 去除 PEM 头尾后重新拼装，并统一换行符（`\r\n`/`\r` → `\n`），兼容带 CRLF 的密钥文件。

## 接口列表

### 订单接口 `OrderApi`

| 方法 | 路径 | 说明 |
|------|------|------|
| `create($biz)` | `POST /openapi/v1/order/create` | 统一下单 |
| `query($biz)` | `POST /openapi/v1/order/query` | 订单查询 |
| `notify($biz)` | `POST /openapi/v1/order/notify` | 重发异步通知 |
| `preCreate($biz)` | `POST /openapi/v1/order/preCreate` | 预下单 |

### 查询接口 `QueryApi`

| 方法 | 路径 | 说明 |
|------|------|------|
| `ip($biz)` | `POST /openapi/v1/query/ip` | IP 地址查询 |
| `mobile($biz)` | `POST /openapi/v1/query/mobile` | 手机号归属地查询 |
| `convertRate($biz)` | `POST /openapi/v1/query/convertRate` | 汇率换算 |

### 退款接口 `RefundApi`

| 方法 | 路径 | 说明 |
|------|------|------|
| `create($biz)` | `POST /openapi/v1/refund/create` | 创建退款 |
| `query($biz)` | `POST /openapi/v1/refund/query` | 退款查询 |

## 调用示例

业务参数既可传数组，也可使用对应的请求模型（类型化、链式赋值）。以下示例假定已按上述「安装与引入」方式加载自动加载，并已获得 `$config`（可由 `examples/config.php` 的 `sdk_config()` 获取）。

### 统一下单

```php
use Shuhuipay\OpenApi\SDK\Api\OrderApi;
use Shuhuipay\OpenApi\SDK\Model\Request\OrderCreateRequest;

$orderApi = new OrderApi($config);

// 方式一：数组
$result = $orderApi->create([
    'paymentMethod' => 'WX_NATIVE',
    'orderNo'       => 'M202611130001',
    'amount'        => '1.00',
    'subject'       => '测试商品',
    'notifyUrl'     => 'https://merchant.com/notify',
    'clientIp'      => '106.37.232.115',
]);

// 方式二：请求模型
$request = (new OrderCreateRequest())
    ->setPaymentMethod('WX_NATIVE')
    ->setOrderNo('M202611130001')
    ->setAmount('1.00')
    ->setSubject('测试商品')
    ->setNotifyUrl('https://merchant.com/notify')
    ->setClientIp('106.37.232.115');
$result = $orderApi->create($request);
```

### 订单查询

```php
$result = $orderApi->query([
    'transactionNo' => 'TR202611130001',
]);
// 或
$result = $orderApi->query((new OrderQueryRequest())->setOrderNo('M202611130001'));
```

### 创建退款

```php
use Shuhuipay\OpenApi\SDK\Api\RefundApi;

$refundApi = new RefundApi($config);
$result = $refundApi->create([
    'refundNo'       => 'RF202611130001',
    'transactionNo'  => 'TR202611130001',
    'refundAmount'   => '1.00',
    'clientIp'       => '106.37.232.115',
]);
```

### 退款查询

```php
$result = $refundApi->query([
    'refundTransactionNo' => 'RFTR202611130001',
]);
```

### IP 地址查询

```php
use Shuhuipay\OpenApi\SDK\Api\QueryApi;

$queryApi = new QueryApi($config);
$result = $queryApi->ip([
    'ipv4' => '8.8.8.8',
]);
```

## 示例与测试

### 引入测试

[`openapi/index.php`](index.php) 用于验证 SDK 能否正常引入：检查 PHP 版本与扩展、逐类加载、`Configuration` 及各 API 实例化、RSA2 签名冒烟，并以网页形式输出结果（核心项决定引入成败，签名冒烟等运行时能力为附加检查）。配置同样从 [`examples/config.php`](examples/config.php) 的 `default` 场景获取。

```shell
php openapi/index.php          # CLI
# 或浏览器访问 http://<站点>/openapi/index.php
```

### 接口示例

`examples/` 目录提供各接口的可运行示例，统一从 [`examples/config.php`](examples/config.php) 取配置：

| 示例 | 接口 |
|------|------|
| `orderCreate.php` | 统一下单 |
| `orderPreCreate.php` | 预下单 |
| `orderQuery.php` | 订单查询 |
| `orderNotify.php` | 重发异步通知 |
| `queryIp.php` | IP 地址查询 |
| `queryMobile.php` | 手机号归属地查询 |
| `queryConvertRate.php` | 汇率换算 |
| `refundCreate.php` | 创建退款 |
| `refundQuery.php` | 退款查询 |

```shell
php openapi/examples/queryIp.php
# 或浏览器访问 http://<站点>/openapi/examples/queryIp.php
```

> 示例会真实调用服务端接口（下单、退款等会产生真实业务数据），请确认凭证与服务地址有效后再运行。

## 错误处理

接口调用失败（响应码非 `0000`）或网络/签名异常时，抛出 `ApiException`：

```php
use Shuhuipay\OpenApi\SDK\ApiException;

try {
    $result = $orderApi->create([...]);
} catch (ApiException $e) {
    // 获取服务端响应码与消息
    echo $e->getMessage();        // 错误消息
    echo $e->getResponseCode();   // 服务端响应码
    echo $e->getResponseData();   // 服务端返回数据
}
```

## 目录结构

```
openapi/
├── composer.json              # SDK 依赖与自动加载声明
├── README.md
├── index.php                  # SDK 引入测试页
├── keys/
│   ├── private_key.pem        # PEM 格式私钥（带头尾）
│   └── private_key.txt        # 纯 Base64 私钥（无头尾）
├── src/
│   ├── Configuration.php      # 配置类
│   ├── ApiException.php       # 异常类
│   ├── Api/
│   │   ├── AbstractApi.php    # API 基类（签名 + 请求 + 响应解析）
│   │   ├── OrderApi.php       # 订单接口
│   │   ├── QueryApi.php       # 查询接口
│   │   └── RefundApi.php      # 退款接口
│   ├── Model/
│   │   ├── Request/           # 各接口请求模型
│   │   └── Response/          # 统一响应模型
│   └── Util/
│       ├── SignUtils.php      # 签名工具
│       ├── CryptoUtils.php    # RSA2/SM2 加解密（兼容私钥换行符）
│       └── HttpClient.php     # HTTP 客户端
└── examples/
    ├── config.php             # 示例公共配置（多场景）
    ├── orderCreate.php        # 统一下单示例
    ├── orderPreCreate.php     # 预下单示例
    ├── orderQuery.php         # 订单查询示例
    ├── orderNotify.php        # 重发异步通知示例
    ├── queryIp.php            # IP 查询示例
    ├── queryMobile.php        # 手机号归属地查询示例
    ├── queryConvertRate.php   # 汇率换算示例
    ├── refundCreate.php       # 创建退款示例
    └── refundQuery.php        # 退款查询示例
```
