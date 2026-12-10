<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Model\Request;

/**
 * 手机号归属地查询请求模型
 */
class QueryMobileRequest extends BaseRequest
{
    protected string $mobile = '';

    public function setMobile(string $mobile): self
    {
        $this->mobile = $mobile;
        return $this;
    }
}
