<?php
/**
 * 检查特定图片在数据库中的存储格式
 */

// 数据库连接
$host = '127.0.0.1';
$dbname = 'renrenshop';
$username = 'renrenshop';
$password = 'vCsczjFFSDjv4QlgePrVf0BEaD1JsLOXdhGVYJYyxOk=';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== 检查图片存储格式 ===\n\n";
    
    $image_filename = 'ad145795ccc71ebd2e58e63315f63dba.jpg';
    
    // 检查商品表中的图片存储
    $sql = "SELECT id, title, thumb, thumb_all FROM renren_shop_goods 
            WHERE thumb LIKE :filename OR thumb_all LIKE :filename 
            LIMIT 5";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':filename' => "%$image_filename%"]);
    $goods = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($goods) {
        echo "找到包含该图片的商品：\n";
        foreach ($goods as $item) {
            echo "商品ID: {$item['id']}\n";
            echo "商品标题: {$item['title']}\n";
            echo "缩略图: {$item['thumb']}\n";
            echo "所有图片: {$item['thumb_all']}\n";
            echo "---\n";
        }
    } else {
        echo "在商品表中未找到该图片\n";
    }
    
    // 检查附件表
    $sql2 = "SELECT * FROM renren_shop_core_attachment 
             WHERE name LIKE :filename OR path LIKE :filename 
             LIMIT 5";
    
    $stmt2 = $pdo->prepare($sql2);
    $stmt2->execute([':filename' => "%$image_filename%"]);
    $attachments = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    
    if ($attachments) {
        echo "\n在附件表中找到：\n";
        foreach ($attachments as $att) {
            echo "ID: {$att['id']}\n";
            echo "文件名: {$att['name']}\n";
            echo "路径: {$att['path']}\n";
            echo "扩展信息: {$att['extend']}\n";
            echo "---\n";
        }
    } else {
        echo "\n在附件表中未找到该图片\n";
    }
    
    // 检查当前OSS配置
    echo "\n=== 当前OSS配置 ===\n";
    $sql3 = "SELECT * FROM renren_shop_settings WHERE `key` = 'upload'";
    $stmt3 = $pdo->prepare($sql3);
    $stmt3->execute();
    $upload_config = $stmt3->fetch(PDO::FETCH_ASSOC);
    
    if ($upload_config) {
        $config = unserialize($upload_config['value']);
        echo "OSS URL: " . ($config['oss']['oss_url'] ?? '未设置') . "\n";
        echo "OSS Scheme: " . ($config['oss']['oss_scheme'] ?? '未设置') . "\n";
    }
    
} catch (PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage() . "\n";
}
?> 