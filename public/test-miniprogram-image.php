<?php
/**
 * 小程序图片访问测试
 */

// 设置响应头
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// 处理OPTIONS请求
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 测试图片URL
$testImages = [
    'https://v5.itapgo.com/img.php?path=image/1/2025/06/6767b8b8e8b8e.png',
    'https://v5.itapgo.com/img.php?path=image/1/2025/06/6767b8b8e8b8e.jpg',
    'https://v5.itapgo.com/img.php?path=image/1/2025/06/6767b8b8e8b8e.jpeg'
];

$results = [];

foreach ($testImages as $url) {
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_NOBODY => true, // 只获取头信息
        CURLOPT_TIMEOUT => 10,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148 MicroMessenger/8.0.0'
    ]);
    
    curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    $error = curl_error($ch);
    curl_close($ch);
    
    $results[] = [
        'url' => $url,
        'status' => $httpCode,
        'content_type' => $contentType,
        'error' => $error,
        'accessible' => $httpCode === 200
    ];
}

// 检查域名解析
$domain = 'v5.itapgo.com';
$ip = gethostbyname($domain);
$dnsResolved = $ip !== $domain;

// 检查SSL证书
$sslContext = stream_context_create([
    'ssl' => [
        'capture_peer_cert' => true,
        'verify_peer' => false,
        'verify_peer_name' => false
    ]
]);

$sslValid = false;
$sslInfo = '';
try {
    $stream = stream_socket_client("ssl://{$domain}:443", $errno, $errstr, 30, STREAM_CLIENT_CONNECT, $sslContext);
    if ($stream) {
        $cert = stream_context_get_params($stream)['options']['ssl']['peer_certificate'];
        $certInfo = openssl_x509_parse($cert);
        $sslValid = time() < $certInfo['validTo_time_t'];
        $sslInfo = "Valid until: " . date('Y-m-d H:i:s', $certInfo['validTo_time_t']);
        fclose($stream);
    }
} catch (Exception $e) {
    $sslInfo = "SSL check failed: " . $e->getMessage();
}

$response = [
    'timestamp' => date('Y-m-d H:i:s'),
    'domain' => $domain,
    'dns_resolved' => $dnsResolved,
    'resolved_ip' => $ip,
    'ssl_valid' => $sslValid,
    'ssl_info' => $sslInfo,
    'image_tests' => $results,
    'miniprogram_requirements' => [
        'https_required' => true,
        'domain_whitelist_required' => true,
        'current_domain' => $domain,
        'proxy_service_active' => file_exists(__DIR__ . '/img.php')
    ],
    'recommendations' => [
        '1. 确保在微信公众平台小程序管理后台添加域名白名单',
        '2. 将 v5.itapgo.com 添加到 request合法域名',
        '3. 将 v5.itapgo.com 添加到 downloadFile合法域名',
        '4. 检查小程序代码中的图片URL格式是否正确'
    ]
];

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?> 