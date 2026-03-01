<?php
/**
 * 图片代理服务 - 解决微信小程序域名白名单问题
 */

// 设置缓存头
header('Cache-Control: public, max-age=86400'); // 缓存1天
header('Access-Control-Allow-Origin: *');

// 获取路径参数
$path = $_SERVER['REQUEST_URI'];
$path = str_replace('/img.php/', '', $path);
$path = str_replace('/img.php?path=', '', $path);

// 如果是查询参数方式
if (empty($path) || $path === '/img.php') {
    $path = $_GET['path'] ?? '';
}

// 清理路径
$path = ltrim($path, '/');
$path = urldecode($path);

if (empty($path)) {
    http_response_code(400);
    exit('Missing path');
}

// 验证路径格式 - 支持实际的文件名格式
if (!preg_match('/^image\/\d+\/\d{4}\/\d{2}\/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|gif|webp)$/i', $path)) {
    http_response_code(400);
    exit('Invalid path');
}

// OSS URL
$ossUrl = "https://mptapgo.oss-cn-shenzhen.aliyuncs.com/{$path}";

// 创建curl请求
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $ossUrl,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; ImageProxy/1.0)',
    CURLOPT_HEADERFUNCTION => function($curl, $header) {
        $len = strlen($header);
        $header = explode(':', $header, 2);
        
        if (count($header) < 2) return $len;
        
        $name = strtolower(trim($header[0]));
        $value = trim($header[1]);
        
        // 转发重要响应头
        if (in_array($name, ['content-type', 'content-length', 'last-modified', 'etag'])) {
            header("{$header[0]}: {$value}");
        }
        
        return $len;
    }
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false || $httpCode !== 200) {
    http_response_code($httpCode ?: 500);
    exit('Image not found');
}

echo $response; 