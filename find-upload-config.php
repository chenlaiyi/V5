<?php
// 数据库连接
$host = '127.0.0.1';
$dbname = 'renrenshop';
$username = 'renrenshop';
$password = 'vCsczjFFSDjv4QlgePrVf0BEaD1JsLOXdhGVYJYyxOk=';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== 查找上传配置 ===\n";
    
    // 查找所有可能包含上传配置的记录
    $sql = "SELECT `key`, `value` FROM renren_shop_settings WHERE `value` LIKE '%upload%' OR `value` LIKE '%oss%'";
    $stmt = $pdo->query($sql);
    $configs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($configs as $config) {
        echo "\n--- Key: {$config['key']} ---\n";
        
        // 尝试反序列化
        $data = unserialize($config['value']);
        if ($data && is_array($data)) {
            // 递归查找upload相关配置
            $found = findUploadConfig($data);
            if ($found) {
                echo "找到上传配置:\n";
                print_r($found);
            }
        }
    }
    
} catch (PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage() . "\n";
}

function findUploadConfig($data, $path = '') {
    $result = [];
    
    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $currentPath = $path ? $path . '.' . $key : $key;
            
            if (strpos($key, 'upload') !== false || strpos($key, 'oss') !== false) {
                $result[$currentPath] = $value;
            }
            
            if (is_array($value)) {
                $subResult = findUploadConfig($value, $currentPath);
                $result = array_merge($result, $subResult);
            }
        }
    }
    
    return $result;
}
?> 