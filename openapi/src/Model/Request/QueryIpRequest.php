<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Model\Request;

/**
 * IP 地址查询请求模型
 *
 * ipv4 与 ipv6 二选一。
 */
class QueryIpRequest extends BaseRequest
{
    protected ?string $ipv4 = null;
    protected ?string $ipv6 = null;
    protected ?string $type = null;

    public function setIpv4(?string $ipv4): self
    {
        $this->ipv4 = $ipv4;
        return $this;
    }

    public function setIpv6(?string $ipv6): self
    {
        $this->ipv6 = $ipv6;
        return $this;
    }

    public function setType(?string $type): self
    {
        $this->type = $type;
        return $this;
    }
}
