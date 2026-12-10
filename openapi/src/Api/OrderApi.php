<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Api;

use JsonSerializable;
use Shuhuipay\OpenApi\SDK\Model\Request\OrderCreateRequest;
use Shuhuipay\OpenApi\SDK\Model\Request\OrderNotifyRequest;
use Shuhuipay\OpenApi\SDK\Model\Request\OrderPreCreateRequest;
use Shuhuipay\OpenApi\SDK\Model\Request\OrderQueryRequest;

/**
 * 订单接口
 *
 * 提供统一下单、订单查询、重发异步通知、预下单能力。
 */
class OrderApi extends AbstractApi
{
    /**
     * 统一下单
     *
     * POST /openapi/v1/order/create
     *
     * @param array|JsonSerializable|OrderCreateRequest $biz 业务参数
     * @return array 聚合支付渠道返回的下单数据
     */
    public function create(array|JsonSerializable|OrderCreateRequest $biz): array
    {
        return $this->request('/openapi/v1/order/create', $biz);
    }

    /**
     * 订单查询
     *
     * POST /openapi/v1/order/query
     *
     * @param array|JsonSerializable|OrderQueryRequest $biz 业务参数（transactionNo 或 orderNo 二选一）
     * @return array 订单详情
     */
    public function query(array|JsonSerializable|OrderQueryRequest $biz): array
    {
        return $this->request('/openapi/v1/order/query', $biz);
    }

    /**
     * 重发异步通知
     *
     * POST /openapi/v1/order/notify
     *
     * @param array|JsonSerializable|OrderNotifyRequest $biz 业务参数（transactionNo 或 orderNo 二选一）
     * @return array 通知发送结果
     */
    public function notify(array|JsonSerializable|OrderNotifyRequest $biz): array
    {
        return $this->request('/openapi/v1/order/notify', $biz);
    }

    /**
     * 预下单
     *
     * POST /openapi/v1/order/preCreate
     *
     * @param array|JsonSerializable|OrderPreCreateRequest $biz 业务参数（仅支持 WX_OFFICIAL_ACCOUNT）
     * @return array 预下单数据
     */
    public function preCreate(array|JsonSerializable|OrderPreCreateRequest $biz): array
    {
        return $this->request('/openapi/v1/order/preCreate', $biz);
    }
}
