<?php
// 数据库连接
$host = '127.0.0.1';
$dbname = 'renrenshop';
$username = 'renrenshop';
$password = 'vCsczjFFSDjv4QlgePrVf0BEaD1JsLOXdhGVYJYyxOk=';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== 检查核心存储配置 ===\n";
    
    // 检查storage配置
    $sql = "SELECT * FROM renren_shop_core_settings WHERE `key` = 'storage'";
    $stmt = $pdo->query($sql);
    $storage_config = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($storage_config) {
        echo "\n--- Storage配置 ---\n";
        echo "原始值: {$storage_config['value']}\n\n";
        
        $storage_data = unserialize($storage_config['value']);
        if ($storage_data) {
            echo "解析后的Storage配置:\n";
            print_r($storage_data);
        }
    }
    
    // 检查attachment配置
    $sql = "SELECT * FROM renren_shop_core_settings WHERE `key` = 'attachment'";
    $stmt = $pdo->query($sql);
    $attachment_config = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($attachment_config) {
        echo "\n--- Attachment配置 ---\n";
        echo "原始值: {$attachment_config['value']}\n\n";
        
        $attachment_data = unserialize($attachment_config['value']);
        if ($attachment_data) {
            echo "解析后的Attachment配置:\n";
            print_r($attachment_data);
        }
    }
    
    // 检查所有core_settings
    echo "\n=== 所有核心设置键 ===\n";
    $sql = "SELECT `key` FROM renren_shop_core_settings";
    $stmt = $pdo->query($sql);
    $keys = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    foreach ($keys as $key) {
        echo "- $key\n";
    }
    
} catch (PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage() . "\n";
}
?> 