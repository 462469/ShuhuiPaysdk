<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Api;

use JsonSerializable;
use Shuhuipay\OpenApi\SDK\Model\Request\RefundCreateRequest;
use Shuhuipay\OpenApi\SDK\Model\Request\RefundQueryRequest;

/**
 * 退款接口
 *
 * 提供创建退款、退款查询能力。
 */
class RefundApi extends AbstractApi
{
    /**
     * 创建退款
     *
     * POST /openapi/v1/refund/create
     *
     * @param array|JsonSerializable|RefundCreateRequest $biz 业务参数
     * @return array 退款结果
     */
    public function create(array|JsonSerializable|RefundCreateRequest $biz): array
    {
        return $this->request('/openapi/v1/refund/create', $biz);
    }

    /**
     * 退款查询
     *
     * POST /openapi/v1/refund/query
     *
     * @param array|JsonSerializable|RefundQueryRequest $biz 业务参数（refundTransactionNo 或 refundNo 二选一）
     * @return array 退款单详情
     */
    public function query(array|JsonSerializable|RefundQueryRequest $biz): array
    {
        return $this->request('/openapi/v1/refund/query', $biz);
    }
}
