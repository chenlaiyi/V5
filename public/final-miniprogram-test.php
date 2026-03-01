<?php
// 最终小程序图片测试
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>小程序图片测试</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .test-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; }
        .success { color: green; }
        .error { color: red; }
        .info { color: blue; }
        img { max-width: 200px; margin: 10px; border: 1px solid #ccc; }
        .url-test { margin: 10px 0; padding: 10px; background: #f5f5f5; }
    </style>
</head>
<body>
    <h1>小程序图片访问测试</h1>
    
    <?php
    // 数据库连接
    $host = '127.0.0.1';
    $dbname = 'renrenshop';
    $username = 'renrenshop';
    $password = 'vCsczjFFSDjv4QlgePrVf0BEaD1JsLOXdhGVYJYyxOk=';
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // 1. 检查OSS配置
        echo '<div class="test-section">';
        echo '<h2>1. OSS配置检查</h2>';
        
        $stmt = $pdo->prepare("SELECT `value` FROM renren_shop_core_settings WHERE `key` = 'storage'");
        $stmt->execute();
        $storageConfig = $stmt->fetchColumn();
        $storage = unserialize($storageConfig);
        
        echo '<p class="info">当前OSS配置:</p>';
        echo '<ul>';
        echo '<li>类型: ' . $storage['type'] . '</li>';
        echo '<li>URL: ' . $storage['oss']['url'] . '</li>';
        echo '<li>协议: ' . $storage['oss']['scheme'] . '</li>';
        echo '</ul>';
        
        if ($storage['oss']['url'] === 'v5.itapgo.com/img.php?path=' && $storage['oss']['scheme'] === 'https://') {
            echo '<p class="success">✅ OSS配置正确，使用代理服务</p>';
        } else {
            echo '<p class="error">❌ OSS配置可能有问题</p>';
        }
        echo '</div>';
        
        // 2. 测试商品图片
        echo '<div class="test-section">';
        echo '<h2>2. 商品图片测试</h2>';
        
        $stmt = $pdo->prepare("SELECT id, title, thumb FROM renren_shop_goods WHERE thumb != '' LIMIT 3");
        $stmt->execute();
        $goods = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($goods as $item) {
            echo '<div class="url-test">';
            echo '<h3>商品: ' . htmlspecialchars($item['title']) . '</h3>';
            
            $originalThumb = $item['thumb'];
            $proxyUrl = "https://v5.itapgo.com/img.php?path=" . ltrim($originalThumb, '/');
            
            echo '<p><strong>原始路径:</strong> ' . htmlspecialchars($originalThumb) . '</p>';
            echo '<p><strong>代理URL:</strong> <a href="' . $proxyUrl . '" target="_blank">' . htmlspecialchars($proxyUrl) . '</a></p>';
            
            // 测试URL可访问性
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $proxyUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HEADER, true);
            curl_setopt($ch, CURLOPT_NOBODY, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
            curl_close($ch);
            
            if ($httpCode === 200) {
                echo '<p class="success">✅ 图片可正常访问 (HTTP ' . $httpCode . ', ' . $contentType . ')</p>';
                echo '<img src="' . $proxyUrl . '" alt="商品图片" />';
            } else {
                echo '<p class="error">❌ 图片访问失败 (HTTP ' . $httpCode . ')</p>';
            }
            
            echo '</div>';
        }
        echo '</div>';
        
        // 3. 小程序域名配置指南
        echo '<div class="test-section">';
        echo '<h2>3. 小程序域名配置指南</h2>';
        echo '<p class="info">要让小程序正常显示图片，需要在微信公众平台进行以下配置：</p>';
        echo '<ol>';
        echo '<li>登录微信公众平台 (mp.weixin.qq.com)</li>';
        echo '<li>进入小程序管理后台</li>';
        echo '<li>找到"开发" → "开发管理" → "开发设置"</li>';
        echo '<li>在"服务器域名"中添加以下域名：</li>';
        echo '<ul>';
        echo '<li><strong>request合法域名:</strong> https://v5.itapgo.com</li>';
        echo '<li><strong>downloadFile合法域名:</strong> https://v5.itapgo.com</li>';
        echo '<li><strong>uploadFile合法域名:</strong> https://v5.itapgo.com</li>';
        echo '</ul>';
        echo '<li>保存配置</li>';
        echo '</ol>';
        echo '<p class="success">配置完成后，小程序就能正常显示图片了！</p>';
        echo '</div>';
        
        // 4. 技术说明
        echo '<div class="test-section">';
        echo '<h2>4. 技术说明</h2>';
        echo '<p>由于阿里云OSS自定义域名 <code>mposs.tapgo.me</code> 的SSL证书过期，我们实施了以下解决方案：</p>';
        echo '<ul>';
        echo '<li>创建了图片代理服务 <code>/img.php</code></li>';
        echo '<li>修改了数据库中的OSS配置，使用代理服务</li>';
        echo '<li>所有图片请求现在通过 <code>https://v5.itapgo.com/img.php</code> 代理到阿里云OSS</li>';
        echo '<li>这样既解决了SSL证书问题，又满足了小程序的HTTPS要求</li>';
        echo '</ul>';
        echo '</div>';
        
    } catch (Exception $e) {
        echo '<div class="test-section">';
        echo '<p class="error">数据库连接错误: ' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '</div>';
    }
    ?>
</body>
</html> 