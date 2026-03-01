<?php
// 数据库连接
$host = '127.0.0.1';
$dbname = 'renrenshop';
$username = 'renrenshop';
$password = 'vCsczjFFSDjv4QlgePrVf0BEaD1JsLOXdhGVYJYyxOk=';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== 查找可能的上传配置表 ===\n";
    
    // 获取所有表名
    $sql = "SHOW TABLES";
    $stmt = $pdo->query($sql);
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // 查找可能包含配置的表
    $config_tables = [];
    foreach ($tables as $table) {
        if (strpos($table, 'config') !== false || 
            strpos($table, 'setting') !== false || 
            strpos($table, 'option') !== false ||
            strpos($table, 'sysset') !== false) {
            $config_tables[] = $table;
        }
    }
    
    echo "找到的配置相关表：\n";
    foreach ($config_tables as $table) {
        echo "- $table\n";
    }
    
    // 检查每个配置表
    foreach ($config_tables as $table) {
        echo "\n=== 检查表: $table ===\n";
        
        try {
            // 查看表结构
            $sql = "DESCRIBE $table";
            $stmt = $pdo->query($sql);
            $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo "表结构:\n";
            foreach ($columns as $column) {
                echo "  {$column['Field']} - {$column['Type']}\n";
            }
            
            // 查找可能的上传配置记录
            $sql = "SELECT * FROM $table WHERE 1=1 LIMIT 5";
            $stmt = $pdo->query($sql);
            $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if ($records) {
                echo "示例记录:\n";
                foreach ($records as $i => $record) {
                    echo "  记录 " . ($i + 1) . ":\n";
                    foreach ($record as $key => $value) {
                        $preview = strlen($value) > 100 ? substr($value, 0, 100) . '...' : $value;
                        echo "    $key: $preview\n";
                    }
                    echo "\n";
                }
            }
            
        } catch (Exception $e) {
            echo "查询失败: " . $e->getMessage() . "\n";
        }
    }
    
} catch (PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage() . "\n";
}
?>
 