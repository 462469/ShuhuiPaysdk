<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Api;

use JsonSerializable;
use Shuhuipay\OpenApi\SDK\ApiException;
use Shuhuipay\OpenApi\SDK\Configuration;
use Shuhuipay\OpenApi\SDK\Model\Response\BaseResponse;
use Shuhuipay\OpenApi\SDK\Util\HttpClient;
use Shuhuipay\OpenApi\SDK\Util\SignUtils;

/**
 * API 基类
 *
 * 封装「构造业务参数 → 签名 → 发送请求 → 解析响应」的公共流程，
 * 子类只需声明接口路径与业务方法。
 */
abstract class AbstractApi
{
    protected Configuration $config;

    protected HttpClient $http;

    public function __construct(Configuration $config)
    {
        $this->config = $config;
        $this->http   = new HttpClient($config->getTimeout());
    }

    /**
     * 发送接口请求
     *
     * @param string              $path 接口路径，如 /openapi/v1/order/create
     * @param array|JsonSerializable $biz  业务参数（数组或请求模型）
     * @return array 业务数据（响应 data）
     * @throws ApiException
     */
    protected function request(string $path, array|JsonSerializable $biz): array
    {
        $bizArray = $biz instanceof JsonSerializable ? $biz->jsonSerialize() : $biz;
        if (!is_array($bizArray)) {
            $bizArray = (array)$bizArray;
        }

        // 构造签名参数并签名
        $signParams = SignUtils::buildSignParams(
            $bizArray,
            $this->config->getAppId(),
            $this->config->getSubMerchantNo(),
            $this->config->getVersion()
        );
        $signParams['sign'] = SignUtils::sign(
            $signParams,
            $this->config->getSignType(),
            $this->config->getPrivateKey()
        );

        // 发送请求
        $url      = $this->config->getDomain() . $path;
        $response = $this->http->post($url, $signParams);

        return $this->handleResponse($response);
    }

    /**
     * 处理响应
     *
     * 成功返回业务数据，失败抛出 ApiException。
     *
     * @param array $response 服务端响应数组
     * @return array 业务数据
     * @throws ApiException
     */
    protected function handleResponse(array $response): array
    {
        $code      = (string)($response['code'] ?? '');
        $message   = (string)($response['message'] ?? '');
        $timestamp = (string)($response['timestamp'] ?? '');
        $data      = $response['data'] ?? [];

        $baseResponse = new BaseResponse($code, $message, $timestamp, $data);

        if (!$baseResponse->isSuccess()) {
            throw new ApiException($message ?: '接口调用失败', $code, $data);
        }

        return is_array($data) ? $data : (array)$data;
    }
}
