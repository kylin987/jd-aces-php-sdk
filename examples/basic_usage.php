<?php
/**
 * JD ACES SDK 使用示例
 */

require_once __DIR__ . '/../vendor/autoload.php';

use JdSdk\JdClient;

// ============================================
// 示例 1: 基础 API 调用
// ============================================

echo "=== 示例 1: 基础 API 调用 ===\n\n";

$client = new JdClient();
$client->appKey = "YOUR_APP_KEY";        // 替换为你的 AppKey
$client->appSecret = "YOUR_APP_SECRET";  // 替换为你的 AppSecret
$client->accessToken = "YOUR_ACCESS_TOKEN"; // 替换为你的 AccessToken
$client->serverUrl = "https://api.jd.com/routerjson";

// 创建请求（以 JosVoucherInfoGetRequest 为例）
// $req = new \JdSdk\request\JosVoucherInfoGetRequest();
// $req->putOtherTextParam("voucher_id", "123456");
// $resp = $client->execute($req, $client->accessToken);
// print_r($resp);

echo "客户端初始化完成\n";
echo "Server URL: {$client->serverUrl}\n";
echo "App Key: {$client->appKey}\n\n";

// ============================================
// 示例 2: TDE 加密/解密
// ============================================

echo "=== 示例 2: TDE 加密/解密 ===\n\n";

// 注意：TDE 需要有效的 AccessToken 和密钥服务
// 以下代码仅展示用法，实际使用需要替换为真实凭据

/*
use ACES\TDEClient;

try {
    $tdeClient = TDEClient::getInstance(
        'YOUR_ACCESS_TOKEN',
        'YOUR_APP_KEY',
        'YOUR_APP_SECRET',
        'https://api.jd.com/routerjson'
    );
    
    // 加密
    $sensitiveData = "13800138000"; // 手机号
    $encrypted = $tdeClient->encrypt($sensitiveData);
    echo "加密后：{$encrypted}\n";
    
    // 解密
    $decrypted = $tdeClient->decrypt($encrypted);
    echo "解密后：{$decrypted}\n";
    
} catch (\Exception $e) {
    echo "TDE 操作失败：" . $e->getMessage() . "\n";
}
*/

echo "TDE 示例已注释，需要真实凭据才能运行\n\n";

// ============================================
// 示例 3: 批量请求
// ============================================

echo "=== 示例 3: 批量请求 ===\n\n";

/*
$requests = [
    ['method' => 'jingdong.voucher.info.get', 'voucher_id' => '1'],
    ['method' => 'jingdong.voucher.info.get', 'voucher_id' => '2'],
    ['method' => 'jingdong.voucher.info.get', 'voucher_id' => '3'],
];

foreach ($requests as $params) {
    $resp = $client->exec($params);
    print_r($resp);
}
*/

echo "批量请求示例已注释\n\n";

// ============================================
// 示例 4: 错误处理
// ============================================

echo "=== 示例 4: 错误处理 ===\n\n";

$client->appKey = "INVALID_KEY";
$client->appSecret = "INVALID_SECRET";

$req = new \JdSdk\request\JosVoucherInfoGetRequest();
$req->putOtherTextParam("voucher_id", "123456");

$resp = $client->execute($req, $client->accessToken);

if (isset($resp['code']) && $resp['code'] !== 0) {
    echo "请求失败:\n";
    echo "错误码：{$resp['code']}\n";
    echo "错误信息：{$resp['msg']}\n";
} else {
    echo "请求成功\n";
    print_r($resp);
}

echo "\n=== 示例结束 ===\n";
