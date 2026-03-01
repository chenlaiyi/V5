<?php
// 数据库连接
$host = '127.0.0.1';
$dbname = 'renrenshop';
$username = 'renrenshop';
$password = 'vCsczjFFSDjv4QlgePrVf0BEaD1JsLOXdhGVYJYyxOk=';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== 所有设置键 ===\n";
    
    $sql = "SELECT DISTINCT `key` FROM renren_shop_settings ORDER BY `key`";
    $stmt = $pdo->query($sql);
    $keys = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    foreach ($keys as $key) {
        echo "- $key\n";
    }
    
    echo "\n=== 检查可能的上传配置键 ===\n";
    
    $possible_keys = ['upload', 'attachment', 'file', 'oss', 'storage', 'media'];
    
    foreach ($possible_keys as $search_key) {
        echo "\n--- 搜索包含 '$search_key' 的键 ---\n";
        
        $sql = "SELECT `key`, LEFT(`value`, 200) as value_preview FROM renren_shop_settings WHERE `key` LIKE '%$search_key%'";
        $stmt = $pdo->query($sql);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($results) {
            foreach ($results as $result) {
                echo "Key: {$result['key']}\n";
                echo "Value preview: {$result['value_preview']}\n";
                echo "---\n";
            }
        } else {
            echo "未找到包含 '$search_key' 的键\n";
        }
    }
    
} catch (PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage() . "\n";
}
?> 