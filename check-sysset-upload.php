<?php
// 数据库连接
$host = '127.0.0.1';
$dbname = 'renrenshop';
$username = 'renrenshop';
$password = 'vCsczjFFSDjv4QlgePrVf0BEaD1JsLOXdhGVYJYyxOk=';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== 检查sysset中的上传配置 ===\n";
    
    $sql = "SELECT `value` FROM renren_shop_settings WHERE `key` = 'sysset'";
    $stmt = $pdo->query($sql);
    $config = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($config) {
        $data = unserialize($config['value']);
        
        if ($data && is_array($data)) {
            // 递归搜索所有可能的上传配置
            echo "=== 搜索上传相关配置 ===\n";
            searchForUpload($data, '');
        }
    }
    
} catch (PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage() . "\n";
}

function searchForUpload($data, $path = '', $level = 0) {
    if ($level > 5) return; // 防止无限递归
    
    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $currentPath = $path ? $path . '.' . $key : $key;
            
            // 检查键名是否包含上传相关关键词
            if (strpos(strtolower($key), 'upload') !== false || 
                strpos(strtolower($key), 'oss') !== false ||
                strpos(strtolower($key), 'attachment') !== false ||
                strpos(strtolower($key), 'file') !== false ||
                strpos(strtolower($key), 'storage') !== false ||
                strpos(strtolower($key), 'image') !== false) {
                
                echo "\n路径: $currentPath\n";
                echo "值: ";
                if (is_array($value)) {
                    print_r($value);
                } else {
                    echo "$value\n";
                }
                echo "---\n";
            }
            
            // 如果值是数组，继续递归搜索
            if (is_array($value)) {
                searchForUpload($value, $currentPath, $level + 1);
            }
        }
    }
}
?> 