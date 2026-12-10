<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Model\Request;

/**
 * 创建退款请求模型
 *
 * transactionNo 与 orderNo 二选一。
 */
class RefundCreateRequest extends BaseRequest
{
    protected string $refundNo = '';
    protected ?string $transactionNo = null;
    protected ?string $orderNo = null;
    protected string $refundAmount = '';
    protected string $clientIp = '';
    protected ?string $notifyUrl = null;
    protected ?string $remark = null;

    public function setRefundNo(string $refundNo): self
    {
        $this->refundNo = $refundNo;
        return $this;
    }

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

    public function setRefundAmount(string|int|float $refundAmount): self
    {
        $this->refundAmount = (string)$refundAmount;
        return $this;
    }

    public function setClientIp(string $clientIp): self
    {
        $this->clientIp = $clientIp;
        return $this;
    }

    public function setNotifyUrl(?string $notifyUrl): self
    {
        $this->notifyUrl = $notifyUrl;
        return $this;
    }

    public function setRemark(?string $remark): self
    {
        $this->remark = $remark;
        return $this;
    }
}
