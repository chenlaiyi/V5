<?php
/**
 * 测试小程序API图片URL
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

// 模拟小程序API请求
$apiUrl = 'https://v5.itapgo.com/shop/api/goods/list';

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $apiUrl,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_USERAGENT => 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148 MicroMessenger/8.0.0'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

$result = [
    'timestamp' => date('Y-m-d H:i:s'),
    'api_url' => $apiUrl,
    'http_code' => $httpCode,
    'error' => $error,
    'response_preview' => null,
    'image_urls_found' => [],
    'image_url_analysis' => []
];

if ($httpCode === 200 && !empty($response)) {
    $data = json_decode($response, true);
    $result['response_preview'] = $data;
    
    // 分析图片URL
    if (isset($data['data']['list']) && is_array($data['data']['list'])) {
        foreach ($data['data']['list'] as $item) {
            if (isset($item['thumb']) && !empty($item['thumb'])) {
                $result['image_urls_found'][] = $item['thumb'];
                
                // 测试图片URL是否可访问
                $testCh = curl_init();
                curl_setopt_array($testCh, [
                    CURLOPT_URL => $item['thumb'],
                    CURLOPT_NOBODY => true,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 5,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_SSL_VERIFYPEER => false
                ]);
                
                curl_exec($testCh);
                $imageHttpCode = curl_getinfo($testCh, CURLINFO_HTTP_CODE);
                curl_close($testCh);
                
                $result['image_url_analysis'][] = [
                    'url' => $item['thumb'],
                    'accessible' => $imageHttpCode === 200,
                    'http_code' => $imageHttpCode,
                    'is_proxy_url' => strpos($item['thumb'], 'v5.itapgo.com/img.php') !== false
                ];
            }
        }
    }
} else {
    $result['response_preview'] = $response;
}

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?> 