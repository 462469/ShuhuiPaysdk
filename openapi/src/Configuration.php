<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK;

/**
 * OpenAPI SDK 配置类
 *
 * 承载应用凭证与服务地址，供各接口 API 类共享。
 */
class Configuration
{
    /**
     * 签名类型：RSA2
     */
    public const SIGN_TYPE_RSA2 = 'RSA2';

    /**
     * 签名类型：SM2
     */
    public const SIGN_TYPE_SM2 = 'SM2';

    private array $config;

    /**
     * @param array $config 配置项
     *   - app_id            string 必填 平台应用ID
     *   - sign_type         string 必填 签名类型 RSA2 | SM2
     *   - private_key       string 必填 私钥（RSA2 为 PEM，SM2 为十六进制）；可传文件路径
     *   - domain            string 必填 服务域名，如 https://api.example.com
     *   - sub_merchant_no   string 选填 默认子商户编号
     *   - timeout           int    选填 请求超时秒数，默认 30
     *   - version           string 选填 接口版本号
     */
    public function __construct(array $config)
    {
        $this->validate($config);

        $this->config = [
            'app_id'          => $config['app_id'],
            'sign_type'       => strtoupper($config['sign_type']),
            'private_key'     => $this->resolvePrivateKey($config['private_key']),
            'domain'          => rtrim((string)$config['domain'], '/'),
            'sub_merchant_no' => $config['sub_merchant_no'] ?? '',
            'timeout'         => (int)($config['timeout'] ?? 30),
            'version'         => $config['version'] ?? '',
        ];
    }

    /**
     * 校验必填配置
     *
     * @throws ApiException
     */
    private function validate(array $config): void
    {
        $required = ['app_id', 'sign_type', 'private_key', 'domain'];
        foreach ($required as $key) {
            if (empty($config[$key])) {
                throw new ApiException("缺少必填配置项：{$key}");
            }
        }

        $signType = strtoupper((string)$config['sign_type']);
        if (!in_array($signType, [self::SIGN_TYPE_RSA2, self::SIGN_TYPE_SM2], true)) {
            throw new ApiException("不支持的签名类型：{$config['sign_type']}，仅支持 RSA2 或 SM2");
        }
    }

    /**
     * 解析私钥：若为文件路径则读取文件内容，否则视为密钥内容
     */
    private function resolvePrivateKey(string $privateKey): string
    {
        if (file_exists($privateKey)) {
            $content = file_get_contents($privateKey);
            if ($content === false) {
                throw new ApiException('读取私钥文件失败：' . $privateKey);
            }
            return trim($content);
        }
        return $privateKey;
    }

    /**
     * 获取平台应用ID
     */
    public function getAppId(): string
    {
        return $this->config['app_id'];
    }

    /**
     * 获取签名类型（RSA2 / SM2）
     */
    public function getSignType(): string
    {
        return $this->config['sign_type'];
    }

    /**
     * 获取私钥
     */
    public function getPrivateKey(): string
    {
        return $this->config['private_key'];
    }

    /**
     * 获取服务域名（不含末尾斜杠）
     */
    public function getDomain(): string
    {
        return $this->config['domain'];
    }

    /**
     * 获取默认子商户编号
     */
    public function getSubMerchantNo(): string
    {
        return $this->config['sub_merchant_no'];
    }

    /**
     * 获取请求超时秒数
     */
    public function getTimeout(): int
    {
        return $this->config['timeout'];
    }

    /**
     * 获取接口版本号
     */
    public function getVersion(): string
    {
        return $this->config['version'];
    }
}
