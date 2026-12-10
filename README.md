# ShuhuiPay OpenAPI SDK

数汇支付（ShuhuiPay）OpenAPI 客户端 SDK，提供订单、退款、查询类接口集成（PHP，命名空间 `Shuhuipay\OpenApi\SDK\`，PSR-4 自动加载）。

## 目录

- [项目简介](#项目简介)
- [功能特性](#功能特性)
- [快速开始](#快速开始)
- [目录结构](#目录结构)
- [接口能力](#接口能力)
- [完整文档](#完整文档)
- [许可证](#许可证)

## 项目简介

本 SDK 将「构造业务参数 → 签名 → 发送请求 → 解析响应」封装为统一的调用流程，业务参数既可直接传数组，也可使用类型化请求模型。签名规则与服务端 `SignVerify` 中间件验签逻辑严格一致。

## 功能特性

- **自动签名**：支持 RSA2（SHA256WithRSA）与 SM2 国密签名，结果 Base64 编码
- **自动解析**：自动发送请求并解析响应 JSON
- **双调用模式**：业务参数支持数组与类型化请求模型两种写法
- **统一异常**：接口失败（非 `0000`）或网络/签名异常时抛出 `ApiException`
- **无需 composer**：内置 PSR-4 自动加载器（`vendor/autoload.php`）

## 快速开始

```php
use Shuhuipay\OpenApi\SDK\Configuration;
use Shuhuipay\OpenApi\SDK\Api\OrderApi;

$config = new Configuration([
    'app_id'          => 'YOUR_APP_ID',
    'sign_type'       => 'RSA2',
    'private_key'     => '/path/to/your/private_key.pem',
    'domain'          => 'https://your-domain',
    'sub_merchant_no' => 'YOUR_SUB_MERCHANT_NO',
]);

$orderApi = new OrderApi($config);
$result = $orderApi->create([
    'paymentMethod' => 'WECHAT_NATIVE',
    'orderNo'       => 'M202611130001',
    'amount'        => '1.00',
    'subject'       => '测试商品',
    'notifyUrl'     => 'https://merchant.com/notify',
    'clientIp'      => '106.37.232.115',
]);
```

## 目录结构

```
.
├── .gitignore
├── LICENSE
├── README.md
└── openapi/
    ├── index.php                    # SDK 引入测试页
    ├── README.md                    # 完整使用文档
    ├── composer.json                # 依赖与 PSR-4 自动加载声明
    ├── examples/                    # 接口调用示例
    │   ├── config.php               # 示例公共配置（多场景）
    │   ├── orderCreate.php          # 统一下单
    │   ├── orderPreCreate.php       # 预下单
    │   ├── orderQuery.php           # 订单查询
    │   ├── orderNotify.php          # 重发异步通知
    │   ├── queryIp.php              # IP 地址查询
    │   ├── queryMobile.php          # 手机号归属地查询
    │   ├── queryConvertRate.php     # 汇率换算
    │   ├── refundCreate.php         # 创建退款
    │   └── refundQuery.php          # 退款查询
    ├── keys/                        # 私钥目录（已被 .gitignore 排除）
    │   └── README.md
    ├── src/                         # SDK 源码
    │   ├── Configuration.php        # 配置类：承载应用凭证与服务地址
    │   ├── ApiException.php         # 异常类：非 0000 或网络/签名异常时抛出
    │   ├── Api/
    │   │   ├── AbstractApi.php      # API 基类：构造参数→签名→请求→解析
    │   │   ├── OrderApi.php         # 订单接口
    │   │   ├── QueryApi.php         # 查询接口
    │   │   └── RefundApi.php        # 退款接口
    │   ├── Model/
    │   │   ├── Request/             # 各接口请求模型
    │   │   └── Response/            # 统一响应模型
    │   └── Util/
    │       ├── SignUtils.php        # 签名工具：contentHash/nonce/签名原文
    │       ├── CryptoUtils.php      # 加解密：RSA2/SM2 签名、PEM 头尾处理
    │       └── HttpClient.php       # HTTP 客户端：form-urlencoded POST
    └── vendor/
        └── autoload.php             # 简易 PSR-4 自动加载器（无需 composer）
```

## 接口能力

| 模块 | 接口 | 方法 |
|------|------|------|
| 订单 `OrderApi` | 统一下单 | `create()` |
| 订单 `OrderApi` | 预下单 | `preCreate()` |
| 订单 `OrderApi` | 订单查询 | `query()` |
| 订单 `OrderApi` | 重发异步通知 | `notify()` |
| 查询 `QueryApi` | IP 地址查询 | `ip()` |
| 查询 `QueryApi` | 手机号归属地查询 | `mobile()` |
| 查询 `QueryApi` | 汇率换算 | `convertRate()` |
| 退款 `RefundApi` | 创建退款 | `create()` |
| 退款 `RefundApi` | 退款查询 | `query()` |

## 完整文档

详细的安装、配置、签名机制、调用示例与错误处理，请参阅 [openapi/README.md](openapi/README.md)。

## 许可证

本项目基于 [MIT License](LICENSE) 开源。
