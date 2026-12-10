<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Model\Request;

/**
 * 退款查询请求模型
 *
 * refundTransactionNo 与 refundNo 二选一。
 */
class RefundQueryRequest extends BaseRequest
{
    protected ?string $refundTransactionNo = null;
    protected ?string $refundNo = null;

    public function setRefundTransactionNo(?string $refundTransactionNo): self
    {
        $this->refundTransactionNo = $refundTransactionNo;
        return $this;
    }

    public function setRefundNo(?string $refundNo): self
    {
        $this->refundNo = $refundNo;
        return $this;
    }
}
