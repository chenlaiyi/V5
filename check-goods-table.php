<?php
// 数据库连接
$host = '127.0.0.1';
$dbname = 'renrenshop';
$username = 'renrenshop';
$password = 'vCsczjFFSDjv4QlgePrVf0BEaD1JsLOXdhGVYJYyxOk=';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== 商品表结构 ===\n";
    
    // 查看商品表结构
    $sql = "DESCRIBE renren_shop_goods";
    $stmt = $pdo->query($sql);
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($columns as $column) {
        echo "{$column['Field']} - {$column['Type']}\n";
    }
    
    echo "\n=== 查找包含图片的字段 ===\n";
    foreach ($columns as $column) {
        if (strpos($column['Field'], 'image') !== false || 
            strpos($column['Field'], 'thumb') !== false || 
            strpos($column['Field'], 'pic') !== false ||
            strpos($column['Field'], 'photo') !== false) {
            echo "图片相关字段: {$column['Field']} - {$column['Type']}\n";
        }
    }
    
    // 查看附件表结构
    echo "\n=== 附件表结构 ===\n";
    $sql2 = "DESCRIBE renren_shop_core_attachment";
    $stmt2 = $pdo->query($sql2);
    $columns2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($columns2 as $column) {
        echo "{$column['Field']} - {$column['Type']}\n";
    }
    
} catch (PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage() . "\n";
}
?> 