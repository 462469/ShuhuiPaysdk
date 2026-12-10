<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Util;

use Shuhuipay\OpenApi\SDK\Configuration;

/**
 * 签名工具类
 *
 * 封装 contentHash、nonce、时间戳、签名原文构造与签名计算，
 * 规则与服务端 SignVerify 中间件验签逻辑严格一致。
 */
class SignUtils
{
    /**
     * 生成随机字符串（防重放）
     */
    public static function generateNonce(): string
    {
        return md5(uniqid((string)mt_rand(), true));
    }

    /**
     * 生成请求时间戳 yyyy-MM-dd HH:mm:ss
     */
    public static function timestamp(): string
    {
        return date('Y-m-d H:i:s');
    }

    /**
     * 计算 contentHash
     *
     * 规则：去除控制字符（0x00-0x1F、0x7F）+ HTML 实体解码后取 SHA256。
     *
     * @param string $bizContent 业务参数 JSON 字符串
     */
    public static function contentHash(string $bizContent): string
    {
        $normalized = preg_replace('/[\x00-\x1F\x7F]/u', '', html_entity_decode($bizContent));
        return hash('sha256', $normalized);
    }

    /**
     * 构造签名原文
     *
     * 规则：按参数名 ASCII 升序排序后，以
     * JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES 序列化。
     *
     * @param array $params 参与签名的参数（不含 sign）
     */
    public static function buildStringToSign(array $params): string
    {
        ksort($params);
        return json_encode($params, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * 计算签名
     *
     * @param array  $params     参与签名的参数（不含 sign）
     * @param string $signType   签名类型 RSA2 | SM2
     * @param string $privateKey 私钥
     */
    public static function sign(array $params, string $signType, string $privateKey): string
    {
        $stringToSign = self::buildStringToSign($params);

        if (strtoupper($signType) === Configuration::SIGN_TYPE_SM2) {
            return CryptoUtils::sm2Sign($stringToSign, $privateKey);
        }
        return CryptoUtils::rsa2Sign($stringToSign, $privateKey);
    }

    /**
     * 构造完整的签名参数（不含 sign）
     *
     * @param array  $bizArray       业务参数数组
     * @param string $appId          平台应用ID
     * @param string $subMerchantNo  子商户编号（为空则不参与签名）
     * @param string $version        版本号（为空则不参与签名）
     * @return array 含 appId/bizContent/contentHash/nonce/timestamp 及可选字段
     */
    public static function buildSignParams(array $bizArray, string $appId, string $subMerchantNo = '', string $version = ''): array
    {
        $bizContent = json_encode($bizArray, JSON_UNESCAPED_UNICODE);

        $params = [
            'appId'       => $appId,
            'bizContent'  => $bizContent,
            'nonce'       => self::generateNonce(),
            'contentHash' => self::contentHash($bizContent),
            'timestamp'   => self::timestamp(),
        ];

        if ($subMerchantNo !== '') {
            $params['subMerchantNo'] = $subMerchantNo;
        }
        if ($version !== '') {
            $params['version'] = $version;
        }

        return $params;
    }
}
