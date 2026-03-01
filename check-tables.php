<?php
// 数据库连接
$host = '127.0.0.1';
$dbname = 'renrenshop';
$username = 'renrenshop';
$password = 'vCsczjFFSDjv4QlgePrVf0BEaD1JsLOXdhGVYJYyxOk=';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== 数据库表列表 ===\n";
    
    // 查看所有表
    $sql = "SHOW TABLES";
    $stmt = $pdo->query($sql);
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "数据库中的表：\n";
    foreach ($tables as $table) {
        echo "- $table\n";
    }
    
    // 查找包含goods的表
    echo "\n=== 包含'goods'的表 ===\n";
    foreach ($tables as $table) {
        if (strpos($table, 'goods') !== false) {
            echo "- $table\n";
        }
    }
    
    // 查找包含shop的表
    echo "\n=== 包含'shop'的表 ===\n";
    foreach ($tables as $table) {
        if (strpos($table, 'shop') !== false) {
            echo "- $table\n";
        }
    }
    
    // 查找包含attachment的表
    echo "\n=== 包含'attachment'的表 ===\n";
    foreach ($tables as $table) {
        if (strpos($table, 'attachment') !== false) {
            echo "- $table\n";
        }
    }
    
} catch (PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage() . "\n";
}
?> 