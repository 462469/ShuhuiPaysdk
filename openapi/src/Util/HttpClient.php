<?php

declare(strict_types=1);

namespace Shuhuipay\OpenApi\SDK\Util;

use Shuhuipay\OpenApi\SDK\ApiException;

/**
 * HTTP 客户端
 *
 * 以 application/x-www-form-urlencoded 方式提交 POST 表单请求。
 */
class HttpClient
{
    /**
     * @param int $timeout 请求超时秒数
     */
    public function __construct(private int $timeout = 30)
    {
    }

    /**
     * 发送 POST 表单请求
     *
     * @param string $url    请求地址
     * @param array  $params 表单参数
     * @return array 解码后的响应数组
     * @throws ApiException
     */
    public function post(string $url, array $params): array
    {
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($params),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/x-www-form-urlencoded',
            ],
        ]);

        $response  = curl_exec($ch);
        $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error     = curl_error($ch);

        curl_close($ch);

        if ($error !== '') {
            throw new ApiException('HTTP 请求失败：' . $error);
        }

        if ($httpCode < 200 || $httpCode >= 300) {
            throw new ApiException('HTTP 请求异常，状态码：' . $httpCode, (string)$httpCode);
        }

        $body = json_decode((string)$response, true);
        if (!is_array($body)) {
            throw new ApiException('响应解析失败，非合法 JSON：' . mb_substr((string)$response, 0, 200));
        }

        return $body;
    }
}
