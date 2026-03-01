<?php
// 数据库连接
$host = '127.0.0.1';
$dbname = 'renrenshop';
$username = 'renrenshop';
$password = 'vCsczjFFSDjv4QlgePrVf0BEaD1JsLOXdhGVYJYyxOk=';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== 检查sysset配置 ===\n";
    
    $sql = "SELECT * FROM renren_shop_settings WHERE `key` = 'sysset'";
    $stmt = $pdo->query($sql);
    $config = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($config) {
        echo "找到sysset配置\n";
        echo "Value: {$config['value']}\n\n";
        
        // 尝试反序列化
        $data = unserialize($config['value']);
        if ($data) {
            echo "=== 反序列化后的配置 ===\n";
            
            // 查找上传相关配置
            if (isset($data['upload'])) {
                echo "Upload配置:\n";
                print_r($data['upload']);
            }
            
            // 查找OSS相关配置
            foreach ($data as $key => $value) {
                if (strpos($key, 'oss') !== false || strpos($key, 'upload') !== false) {
                    echo "$key:\n";
                    print_r($value);
                    echo "\n";
                }
            }
        }
    } else {
        echo "未找到sysset配置\n";
    }
    
} catch (PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage() . "\n";
}
?> 