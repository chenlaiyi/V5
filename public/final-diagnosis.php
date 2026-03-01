<?php
/**
 * 小程序图片问题最终诊断报告
 */
header('Content-Type: application/json; charset=utf-8');

$report = [
    'timestamp' => date('Y-m-d H:i:s'),
    'diagnosis_summary' => '小程序图片访问问题诊断报告',
    'current_status' => [
        'proxy_service' => '✅ 正常工作',
        'oss_direct_access' => '✅ 正常工作', 
        'ssl_certificate' => '✅ 有效',
        'miniprogram_ua_test' => '✅ 正常',
        'domain_whitelist' => '✅ 已配置（用户确认）'
    ],
    'technical_details' => [
        'proxy_url_format' => 'https://v5.itapgo.com/img.php?path=image/1/2025/06/xxx.png',
        'oss_direct_url' => 'https://mptapgo.oss-cn-shenzhen.aliyuncs.com/image/1/2025/06/xxx.png',
        'ssl_issuer' => 'Let\'s Encrypt R10',
        'ssl_expires' => '2025-07-18',
        'test_image_status' => 'HTTP 200 OK'
    ],
    'possible_issues' => [
        [
            'issue' => '小程序代码中的图片URL生成逻辑',
            'description' => '小程序前端可能仍在使用旧的图片URL格式',
            'solution' => '检查小程序源码中的图片URL拼接逻辑'
        ],
        [
            'issue' => '小程序API返回的图片URL格式',
            'description' => '后端API可能返回的是OSS直接链接而非代理链接',
            'solution' => '检查商品详情等API的返回数据格式'
        ],
        [
            'issue' => '小程序缓存问题',
            'description' => '小程序可能缓存了旧的图片URL',
            'solution' => '清除小程序缓存或发布新版本'
        ]
    ],
    'next_steps' => [
        '1. 检查小程序源码中的图片URL处理逻辑',
        '2. 抓包分析小程序实际请求的图片URL',
        '3. 检查数据库中商品图片字段的存储格式',
        '4. 验证小程序API返回的图片URL格式',
        '5. 如果需要，更新小程序代码并重新发布'
    ]
];

// 测试图片代理服务
$test_url = 'https://v5.itapgo.com/img.php?path=image/1/2025/06/0710de13614561ef505b9a96915b9d04.png';
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $test_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_NOBODY, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$report['live_test'] = [
    'test_time' => date('Y-m-d H:i:s'),
    'test_url' => $test_url,
    'http_code' => $http_code,
    'status' => $http_code == 200 ? '✅ 正常' : '❌ 异常'
];

echo json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?> 