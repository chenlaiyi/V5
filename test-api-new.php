<?php
// 测试小程序API返回的图片URL格式
header('Content-Type: application/json; charset=utf-8');

$results = [
    'timestamp' => date('Y-m-d H:i:s'),
    'tests' => []
];

// 模拟小程序请求头
$headers = [
    'User-Agent: MicroMessenger/8.0.0',
    'Content-Type: application/json',
    'Accept: application/json'
];

// 测试不同的API端点
$test_urls = [
    'https://v5.itapgo.com/shop/client/goods/detail?id=1',
    'https://v5.itapgo.com/shop/client/goods/list',
    'https://v5.itapgo.com/shop/client/index',
];

foreach ($test_urls as $url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    // 分析响应中的图片URL
    $image_analysis = [];
    if ($response && $http_code == 200) {
        // 查找OSS直接链接
        preg_match_all('/https?:\/\/[^"\']*\.oss[^"\']*\.(jpg|jpeg|png|gif|webp)/i', $response, $oss_matches);
        // 查找代理链接
        preg_match_all('/https?:\/\/[^"\']*img\.php\?path=[^"\']*\.(jpg|jpeg|png|gif|webp)/i', $response, $proxy_matches);
        // 查找所有图片路径
        preg_match_all('/["\'][^"\']*\.(jpg|jpeg|png|gif|webp)["\']?/i', $response, $all_images);
        
        $image_analysis = [
            'oss_urls' => $oss_matches[0] ?? [],
            'proxy_urls' => $proxy_matches[0] ?? [],
            'all_image_paths' => array_slice($all_images[0] ?? [], 0, 10) // 只显示前10个
        ];
    }
    
    $results['tests'][] = [
        'url' => $url,
        'http_code' => $http_code,
        'error' => $error,
        'response_length' => strlen($response),
        'response_preview' => $http_code == 200 ? substr($response, 0, 500) : substr($response, 0, 200),
        'image_analysis' => $image_analysis
    ];
}

// 检查数据库中的商品图片配置
try {
    $pdo = new PDO('mysql:host=localhost;dbname=renren_shop;charset=utf8mb4', 'root', 'Aa123456');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 查询商品表中的图片字段
    $stmt = $pdo->prepare("SELECT id, title, thumb, images FROM ims_ewei_shop_goods WHERE status = 1 AND deleted = 0 LIMIT 3");
    $stmt->execute();
    $goods = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $results['database_goods'] = $goods;
    
    // 查询OSS配置
    $stmt = $pdo->prepare("SELECT * FROM ims_ewei_shop_sysset WHERE `key` LIKE '%oss%'");
    $stmt->execute();
    $oss_config = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $results['oss_config'] = $oss_config;
    
} catch (Exception $e) {
    $results['database_error'] = $e->getMessage();
}

echo json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?> 