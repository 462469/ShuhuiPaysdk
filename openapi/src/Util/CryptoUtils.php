<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Util;

use Shuhuipay\OpenApi\SDK\ApiException;
use Rtgm\sm\RtSm2;

/**
 * 加解密工具类
 *
 * 提供 RSA2、SM2 签名及 PEM 密钥头尾处理，签名逻辑与服务端验签严格一致。
 */
class CryptoUtils
{
    /**
     * 移除 PEM 密钥的头和尾
     */
    public static function trimHeaderAndFooter(string $keyContent): string
    {
        // 统一换行符，兼容 Windows CRLF / 旧 Mac CR，避免残留 \r 污染 Base64
        $keyContent = str_replace(["\r\n", "\r"], "\n", $keyContent);
        $keyContent = str_replace(
            [
                '-----BEGIN PUBLIC KEY-----',
                '-----END PUBLIC KEY-----',
                '-----BEGIN PRIVATE KEY-----',
                '-----END PRIVATE KEY-----',
            ],
            '',
            $keyContent
        );
        return trim($keyContent);
    }

    /**
     * 添加 PEM 密钥的头和尾
     *
     * @param int $type 1:公钥 2:私钥
     */
    public static function addHeaderAndFooter(int $type, string $keyContent): string
    {
        if ($type === 1) {
            return "-----BEGIN PUBLIC KEY-----\n"
                . wordwrap($keyContent, 64, "\n", true)
                . "\n-----END PUBLIC KEY-----";
        }
        return "-----BEGIN PRIVATE KEY-----\n"
            . wordwrap($keyContent, 64, "\n", true)
            . "\n-----END PRIVATE KEY-----";
    }

    /**
     * RSA2 签名（SHA256withRSA）
     *
     * @param string $stringToSign 签名原文
     * @param string $privateKey 私钥（PEM 或 Base64 内容）
     * @return string Base64 编码的签名
     * @throws ApiException
     */
    public static function rsa2Sign(string $stringToSign, string $privateKey): string
    {
        $privateKey = self::trimHeaderAndFooter($privateKey);
        $privateKey = self::addHeaderAndFooter(2, $privateKey);

        $resource = openssl_pkey_get_private($privateKey);
        if ($resource === false) {
            throw new ApiException('RSA2 签名失败：无效的私钥 - ' . openssl_error_string());
        }

        $signature = '';
        if (!openssl_sign($stringToSign, $signature, $resource, OPENSSL_ALGO_SHA256)) {
            throw new ApiException('RSA2 签名失败：' . openssl_error_string());
        }

        return base64_encode($signature);
    }

    /**
     * SM2 签名（标准国密，使用 SM3 摘要）
     *
     * @param string $stringToSign 签名原文
     * @param string $privateKey 私钥（十六进制字符串）
     * @return string Base64 编码的签名
     * @throws ApiException
     */
    public static function sm2Sign(string $stringToSign, string $privateKey): string
    {
        try {
            $sm2 = new RtSm2();
            // doSign 返回十六进制签名，转换为 Base64
            $hexSignature = $sm2->doSign($stringToSign, strtolower($privateKey));
            return base64_encode(hex2bin($hexSignature));
        } catch (\Throwable $e) {
            throw new ApiException('SM2 签名失败：' . $e->getMessage(), '', null, $e);
        }
    }
}
