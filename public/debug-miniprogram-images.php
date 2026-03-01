<?php
/**
 * 调试小程序图片问题
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$result = [
    'timestamp' => date('Y-m-d H:i:s'),
    'tests' => []
];

// 测试1: 检查OSS配置
$result['tests']['oss_config'] = [
    'description' => '检查OSS配置',
    'status' => 'checking'
];

try {
    $pdo = new PDO("mysql:host=localhost;dbname=renren_shop;charset=utf8mb4", "root", "Tapgo@2024");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->prepare("SELECT name, value FROM renren_shop_core_settings WHERE name IN ('oss_url', 'oss_scheme')");
    $stmt->execute();
    $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    $result['tests']['oss_config']['data'] = $settings;
    $result['tests']['oss_config']['status'] = 'success';
} catch (Exception $e) {
    $result['tests']['oss_config']['error'] = $e->getMessage();
    $result['tests']['oss_config']['status'] = 'error';
}

// 测试2: 检查图片代理服务
$result['tests']['proxy_service'] = [
    'description' => '检查图片代理服务',
    'status' => 'checking'
];

$testImagePath = 'image/1/2025/06/0710de13614561ef505b9a96915b9d04.png';
$proxyUrl = "https://v5.itapgo.com/img.php?path=" . $testImagePath;

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $proxyUrl,
    CURLOPT_NOBODY => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_SSL_VERIFYPEER => false
]);

curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
curl_close($ch);

$result['tests']['proxy_service']['data'] = [
    'test_url' => $proxyUrl,
    'http_code' => $httpCode,
    'content_type' => $contentType,
    'accessible' => $httpCode === 200
];
$result['tests']['proxy_service']['status'] = $httpCode === 200 ? 'success' : 'error';

// 测试3: 检查直接OSS访问
$result['tests']['direct_oss'] = [
    'description' => '检查直接OSS访问',
    'status' => 'checking'
];

$directUrl = "https://mptapgo.oss-cn-shenzhen.aliyuncs.com/" . $testImagePath;

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $directUrl,
    CURLOPT_NOBODY => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_SSL_VERIFYPEER => false
]);

curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
curl_close($ch);

$result['tests']['direct_oss']['data'] = [
    'test_url' => $directUrl,
    'http_code' => $httpCode,
    'content_type' => $contentType,
    'accessible' => $httpCode === 200
];
$result['tests']['direct_oss']['status'] = $httpCode === 200 ? 'success' : 'error';

// 测试4: 检查小程序User-Agent访问
$result['tests']['miniprogram_ua'] = [
    'description' => '使用小程序User-Agent测试',
    'status' => 'checking'
];

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $proxyUrl,
    CURLOPT_NOBODY => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_USERAGENT => 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148 MicroMessenger/8.0.0'
]);

curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
curl_close($ch);

$result['tests']['miniprogram_ua']['data'] = [
    'test_url' => $proxyUrl,
    'http_code' => $httpCode,
    'content_type' => $contentType,
    'accessible' => $httpCode === 200,
    'user_agent' => 'MicroMessenger/8.0.0'
];
$result['tests']['miniprogram_ua']['status'] = $httpCode === 200 ? 'success' : 'error';

// 测试5: 检查HTTPS证书
$result['tests']['ssl_check'] = [
    'description' => '检查SSL证书',
    'status' => 'checking'
];

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $proxyUrl,
    CURLOPT_NOBODY => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_CERTINFO => true
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$sslError = curl_error($ch);
$certInfo = curl_getinfo($ch, CURLINFO_CERTINFO);
curl_close($ch);

$result['tests']['ssl_check']['data'] = [
    'http_code' => $httpCode,
    'ssl_error' => $sslError,
    'cert_info' => $certInfo,
    'ssl_valid' => empty($sslError)
];
$result['tests']['ssl_check']['status'] = empty($sslError) ? 'success' : 'error';

// 总结
$allSuccess = true;
foreach ($result['tests'] as $test) {
    if ($test['status'] !== 'success') {
        $allSuccess = false;
        break;
    }
}

$result['summary'] = [
    'all_tests_passed' => $allSuccess,
    'recommendation' => $allSuccess ? 
        '所有测试通过，图片代理服务工作正常。如果小程序仍无法显示图片，请检查小程序代码中的图片URL生成逻辑。' :
        '发现问题，请查看具体测试结果。'
];

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?> 