<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Model\Response;

/**
 * 统一响应模型
 *
 * 承载服务端返回的 code/message/timestamp/data。
 */
class BaseResponse
{
    public function __construct(
        protected string $code,
        protected string $message,
        protected string $timestamp,
        protected mixed $data
    ) {
    }

    /**
     * 是否成功
     */
    public function isSuccess(): bool
    {
        return $this->code === '0000';
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getTimestamp(): string
    {
        return $this->timestamp;
    }

    public function getData(): mixed
    {
        return $this->data;
    }
}
