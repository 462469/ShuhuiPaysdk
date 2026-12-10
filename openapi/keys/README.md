# 私钥目录

把你的商户 RSA2 私钥放到这里（两种格式二选一）：

- `private_key.pem` —— PEM 格式（带 `-----BEGIN PRIVATE KEY-----` 头尾）
- `private_key.txt` —— 纯 Base64 格式

⚠️ 这两个文件包含商户私钥，已被 `.gitignore` 排除，**请勿提交到公开仓库**。

`examples/config.php` 里的 `private_key` 路径指向这里，填你自己的密钥即可。
