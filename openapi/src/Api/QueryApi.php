<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Api;

use JsonSerializable;
use Shuhuipay\OpenApi\SDK\Model\Request\QueryConvertRateRequest;
use Shuhuipay\OpenApi\SDK\Model\Request\QueryIpRequest;
use Shuhuipay\OpenApi\SDK\Model\Request\QueryMobileRequest;

/**
 * 查询接口
 *
 * 提供 IP 地址查询、手机号归属地查询、汇率换算能力。
 */
class QueryApi extends AbstractApi
{
    /**
     * IP 地址查询
     *
     * POST /openapi/v1/query/ip
     *
     * @param array|JsonSerializable|QueryIpRequest $biz 业务参数（ipv4 或 ipv6 二选一）
     * @return array IP 归属地信息
     */
    public function ip(array|JsonSerializable|QueryIpRequest $biz): array
    {
        return $this->request('/openapi/v1/query/ip', $biz);
    }

    /**
     * 手机号归属地查询
     *
     * POST /openapi/v1/query/mobile
     *
     * @param array|JsonSerializable|QueryMobileRequest $biz 业务参数
     * @return array 手机号归属地信息
     */
    public function mobile(array|JsonSerializable|QueryMobileRequest $biz): array
    {
        return $this->request('/openapi/v1/query/mobile', $biz);
    }

    /**
     * 汇率换算
     *
     * POST /openapi/v1/query/convertRate
     *
     * @param array|JsonSerializable|QueryConvertRateRequest $biz 业务参数
     * @return array 换算结果
     */
    public function convertRate(array|JsonSerializable|QueryConvertRateRequest $biz): array
    {
        return $this->request('/openapi/v1/query/convertRate', $biz);
    }
}
