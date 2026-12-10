<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Model\Request;

/**
 * 重发异步通知请求模型
 *
 * transactionNo 与 orderNo 二选一。
 */
class OrderNotifyRequest extends BaseRequest
{
    protected ?string $transactionNo = null;
    protected ?string $orderNo = null;

    public function setTransactionNo(?string $transactionNo): self
    {
        $this->transactionNo = $transactionNo;
        return $this;
    }

    public function setOrderNo(?string $orderNo): self
    {
        $this->orderNo = $orderNo;
        return $this;
    }
}
