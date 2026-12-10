<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Model\Request;

/**
 * 汇率换算请求模型
 */
class QueryConvertRateRequest extends BaseRequest
{
    protected string $fromCode = '';
    protected ?string $toCode = null;
    protected string $money = '';

    public function setFromCode(string $fromCode): self
    {
        $this->fromCode = $fromCode;
        return $this;
    }

    public function setToCode(?string $toCode): self
    {
        $this->toCode = $toCode;
        return $this;
    }

    public function setMoney(string|int|float $money): self
    {
        $this->money = (string)$money;
        return $this;
    }
}
