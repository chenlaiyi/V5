<?php
/**
 * 检查小程序实际使用的图片URL
 */

// 数据库连接
$host = 'localhost';
$dbname = 'renren_shop';
$username = 'renren_shop';
$password = 'Tapgo@2024';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 检查OSS配置
    $stmt = $pdo->prepare("SELECT * FROM renren_shop_core_settings WHERE name LIKE '%oss%' OR name LIKE '%upload%'");
    $stmt->execute();
    $ossConfig = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 检查商品图片
    $stmt = $pdo->prepare("SELECT id, title, thumb, banner FROM renren_shop_goods LIMIT 5");
    $stmt->execute();
    $goods = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 检查轮播图
    $stmt = $pdo->prepare("SELECT * FROM renren_shop_core_adv WHERE enabled = 1 LIMIT 3");
    $stmt->execute();
    $banners = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    header('Content-Type: application/json; charset=utf-8');
    
    $response = [
        'timestamp' => date('Y-m-d H:i:s'),
        'oss_config' => $ossConfig,
        'sample_goods' => $goods,
        'sample_banners' => $banners,
        'image_url_analysis' => []
    ];
    
    // 分析图片URL
    foreach ($goods as $item) {
        if (!empty($item['thumb'])) {
            $response['image_url_analysis'][] = [
                'type' => 'goods_thumb',
                'id' => $item['id'],
                'original_url' => $item['thumb'],
                'should_be' => 'https://v5.itapgo.com/img.php?path=' . ltrim($item['thumb'], '/')
            ];
        }
        if (!empty($item['banner'])) {
            $bannerImages = json_decode($item['banner'], true);
            if (is_array($bannerImages)) {
                foreach ($bannerImages as $img) {
                    $response['image_url_analysis'][] = [
                        'type' => 'goods_banner',
                        'id' => $item['id'],
                        'original_url' => $img,
                        'should_be' => 'https://v5.itapgo.com/img.php?path=' . ltrim($img, '/')
                    ];
                }
            }
        }
    }
    
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
} catch (PDOException $e) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'error' => 'Database connection failed: ' . $e->getMessage()
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
?> 