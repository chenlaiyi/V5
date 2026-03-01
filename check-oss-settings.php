<?php
// 数据库连接
$host = '127.0.0.1';
$dbname = 'renrenshop';
$username = 'renrenshop';
$password = 'vCsczjFFSDjv4QlgePrVf0BEaD1JsLOXdhGVYJYyxOk=';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== 查找所有配置表 ===\n";
    
    // 查找所有可能的配置表
    $tables = ['renren_shop_settings', 'renren_shop_core_settings'];
    
    foreach ($tables as $table) {
        echo "\n--- 检查表: $table ---\n";
        
        try {
            $sql = "SELECT * FROM $table WHERE `key` LIKE '%upload%' OR `key` LIKE '%oss%'";
            $stmt = $pdo->query($sql);
            $configs = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if ($configs) {
                foreach ($configs as $config) {
                    echo "Key: {$config['key']}\n";
                    if (isset($config['value'])) {
                        echo "Value: {$config['value']}\n";
                    }
                    if (isset($config['data'])) {
                        echo "Data: {$config['data']}\n";
                    }
                    echo "---\n";
                }
            } else {
                echo "未找到相关配置\n";
            }
        } catch (Exception $e) {
            echo "表不存在或查询失败: " . $e->getMessage() . "\n";
        }
    }
    
    // 查看所有设置
    echo "\n=== 查看所有设置键 ===\n";
    try {
        $sql = "SELECT `key` FROM renren_shop_settings LIMIT 20";
        $stmt = $pdo->query($sql);
        $keys = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        foreach ($keys as $key) {
            echo "- $key\n";
        }
    } catch (Exception $e) {
        echo "查询失败: " . $e->getMessage() . "\n";
    }
    
} catch (PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage() . "\n";
}
?> 