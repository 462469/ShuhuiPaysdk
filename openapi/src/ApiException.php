<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK;

/**
 * OpenAPI SDK 异常
 *
 * 接口调用失败（非 0000 响应码）或网络/签名异常时抛出。
 */
class ApiException extends \Exception
{
    /**
     * 服务端返回的业务响应码（非 0000）
     */
    protected string $responseCode;

    /**
     * 服务端返回的原始数据
     */
    protected mixed $responseData;

    public function __construct(string $message, string $responseCode = '', mixed $responseData = null, ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
        $this->responseCode = $responseCode;
        $this->responseData  = $responseData;
    }

    /**
     * 获取服务端响应码
     */
    public function getResponseCode(): string
    {
        return $this->responseCode;
    }

    /**
     * 获取服务端返回的原始数据
     */
    public function getResponseData(): mixed
    {
        return $this->responseData;
    }
}
