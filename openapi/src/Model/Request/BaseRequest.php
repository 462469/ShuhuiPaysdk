<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Model\Request;

/**
 * 请求模型基类
 *
 * 各接口请求模型继承本类，业务参数以 camelCase 属性声明，
 * 通过 setter 链式赋值，jsonSerialize 自动输出非空字段为 bizContent。
 */
abstract class BaseRequest implements \JsonSerializable
{
    /**
     * 序列化为业务参数数组（自动过滤 null 字段）
     *
     * @return array
     */
    public function jsonSerialize(): mixed
    {
        $data = [];
        foreach (get_object_vars($this) as $key => $value) {
            if ($value !== null) {
                $data[$key] = $value;
            }
        }
        return $data;
    }
}
