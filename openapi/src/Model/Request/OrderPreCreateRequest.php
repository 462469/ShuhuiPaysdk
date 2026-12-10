<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Model\Request;

/**
 * 预下单请求模型
 *
 * 字段同统一下单，仅支持 paymentMethod = WX_OFFICIAL_ACCOUNT。
 */
class OrderPreCreateRequest extends BaseRequest
{
    protected string $paymentMethod = '';
    protected string $orderNo = '';
    protected string $amount = '';
    protected string $subject = '';
    protected ?string $description = null;
    protected string $notifyUrl = '';
    protected ?string $returnUrl = null;
    protected string $clientIp = '';
    protected ?string $merchantUrl = null;
    protected ?string $appId = null;
    protected ?string $openId = null;
    protected ?string $buyerId = null;
    protected ?int $expireMinutes = null;
    protected ?int $needCode = null;

    public function setPaymentMethod(string $paymentMethod): self
    {
        $this->paymentMethod = $paymentMethod;
        return $this;
    }

    public function setOrderNo(string $orderNo): self
    {
        $this->orderNo = $orderNo;
        return $this;
    }

    public function setAmount(string|int|float $amount): self
    {
        $this->amount = (string)$amount;
        return $this;
    }

    public function setSubject(string $subject): self
    {
        $this->subject = $subject;
        return $this;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function setNotifyUrl(string $notifyUrl): self
    {
        $this->notifyUrl = $notifyUrl;
        return $this;
    }

    public function setReturnUrl(?string $returnUrl): self
    {
        $this->returnUrl = $returnUrl;
        return $this;
    }

    public function setClientIp(string $clientIp): self
    {
        $this->clientIp = $clientIp;
        return $this;
    }

    public function setMerchantUrl(?string $merchantUrl): self
    {
        $this->merchantUrl = $merchantUrl;
        return $this;
    }

    public function setAppId(?string $appId): self
    {
        $this->appId = $appId;
        return $this;
    }

    public function setOpenId(?string $openId): self
    {
        $this->openId = $openId;
        return $this;
    }

    public function setBuyerId(?string $buyerId): self
    {
        $this->buyerId = $buyerId;
        return $this;
    }

    public function setExpireMinutes(?int $expireMinutes): self
    {
        $this->expireMinutes = $expireMinutes;
        return $this;
    }

    public function setNeedCode(?int $needCode): self
    {
        $this->needCode = $needCode;
        return $this;
    }
}
