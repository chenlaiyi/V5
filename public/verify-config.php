<?php
// 快速验证OSS配置
echo "<h2>OSS配置验证</h2>";
echo "<p>时间: " . date('Y-m-d H:i:s') . "</p>";

// 测试图片代理
$testImagePath = 'image/19/2024/03/test.jpg';
$proxyUrl = "https://v5.itapgo.com/img.php?path=" . $testImagePath;

echo "<h3>1. 图片代理测试</h3>";
echo "<p>代理URL: <a href='$proxyUrl' target='_blank'>$proxyUrl</a></p>";

// 测试代理响应
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $proxyUrl);
curl_setopt($ch, CURLOPT_NOBODY, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 200) {
    echo "<p style='color:green'>✓ 图片代理服务正常</p>";
} else {
    echo "<p style='color:red'>✗ 图片代理异常 (HTTP $httpCode)</p>";
}

echo "<h3>2. 预期结果</h3>";
echo "<p>如果OSS配置已正确更新，小程序API现在应该返回这样的图片URL：</p>";
echo "<code>https://v5.itapgo.com/img.php?path=image/19/2024/03/example.jpg</code>";

echo "<h3>3. 测试建议</h3>";
echo "<ul>";
echo "<li><strong>立即测试小程序</strong> - 查看商品图片是否显示</li>";
echo "<li><strong>清理小程序缓存</strong> - 如果还不显示，清理小程序缓存</li>";
echo "<li><strong>真机测试</strong> - 在真机上测试，避免开发工具缓存</li>";
echo "</ul>";

echo "<h3>4. 如果图片正常显示</h3>";
echo "<p style='color:green;font-weight:bold;'>🎉 恭喜！问题已解决！</p>";
echo "<p>说明问题确实是OSS配置没有真正生效，现在已经修复。</p>";

echo "<h3>5. 如果图片还是不显示</h3>";
echo "<p>可能的原因：</p>";
echo "<ul>";
echo "<li>小程序缓存问题 - 需要彻底清理缓存</li>";
echo "<li>小程序代码问题 - 图片组件处理URL的方式</li>";
echo "<li>网络问题 - 小程序无法访问代理URL</li>";
echo "</ul>";
?> 