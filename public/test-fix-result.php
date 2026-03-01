<?php
/**
 * 测试小程序图片问题修复结果
 */
header('Content-Type: application/json; charset=utf-8');

// 数据库连接
$host = '127.0.0.1';
$dbname = 'renrenshop';
$username = 'renrenshop';
$password = 'vCsczjFFSDjv4QlgePrVf0BEaD1JsLOXdhGVYJYyxOk=';

$result = [
    'timestamp' => date('Y-m-d H:i:s'),
    'test_summary' => '小程序图片问题修复验证',
    'tests' => []
];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 测试1: 检查OSS配置
    $sql = "SELECT * FROM renren_shop_core_settings WHERE `key` = 'storage'";
    $stmt = $pdo->query($sql);
    $storage_config = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($storage_config) {
        $storage_data = unserialize($storage_config['value']);
        $result['tests']['oss_config'] = [
            'name' => 'OSS配置检查',
            'status' => $storage_data['oss']['url'] === 'v5.itapgo.com/img.php?path=' ? '✅ 正确' : '❌ 错误',
            'current_url' => $storage_data['oss']['url'],
            'expected_url' => 'v5.itapgo.com/img.php?path='
        ];
    }
    
    // 测试2: 检查示例商品图片
    $sql = "SELECT id, title, thumb FROM renren_shop_goods WHERE thumb LIKE '%ad145795ccc71ebd2e58e63315f63dba%' LIMIT 1";
    $stmt = $pdo->query($sql);
    $goods = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($goods) {
        $expected_url = 'https://v5.itapgo.com/img.php?path=' . $goods['thumb'];
        
        // 测试图片代理是否工作
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $expected_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        $result['tests']['sample_image'] = [
            'name' => '示例商品图片测试',
            'goods_id' => $goods['id'],
            'goods_title' => $goods['title'],
            'image_path' => $goods['thumb'],
            'expected_url' => $expected_url,
            'http_code' => $http_code,
            'status' => $http_code == 200 ? '✅ 可访问' : '❌ 无法访问'
        ];
    }
    
    // 总结
    $all_passed = true;
    foreach ($result['tests'] as $test) {
        if (strpos($test['status'], '❌') !== false) {
            $all_passed = false;
            break;
        }
    }
    
    $result['summary'] = [
        'overall_status' => $all_passed ? '✅ 修复成功' : '❌ 仍有问题',
        'message' => $all_passed ? 
            '所有测试通过！小程序现在应该可以正常显示图片了。' : 
            '部分测试失败，请检查具体问题。'
    ];
    
} catch (Exception $e) {
    $result['error'] = '测试过程中发生错误: ' . $e->getMessage();
}

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?> 