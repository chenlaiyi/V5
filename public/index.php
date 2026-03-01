<?php
 /**
 * 人人商城5.0
 * @author 青岛易联互动网络科技有限公司
 * @copyright Copyright (c) 2015-2021 Qingdao Elinkint Network Technology Co., Ltd.
 * @link https://www.rrsc.cn
 * @warning This is not a free software, please get the license before use.
 * @warning 这不是一个免费的软件，使用前请先获取正版授权。
 * @warning This file is licensed to v5.itapgo.com(203595).
 */

/**
 * 人人商城5.0
 * @author 青岛易联互动网络科技有限公司
 * @copyright Copyright (c) 2015-2021 Qingdao Elinkint Network Technology Co., Ltd.
 * @link https://www.rrsc.cn
 * @warning This is not a free software, please get the license before use.
 * @warning 这不是一个免费的软件，使用前请先获取正版授权。
 */

// 开发模式
defined('YII_DEBUG') or define('YII_DEBUG', false);
defined('YII_ENV') or define('YII_ENV', 'prod');

require __DIR__ . '/../common/config/bootstrap.php';
require __DIR__ . '/../common/functions.php';

if (APP_ENTER == 'w7') {
    defined('IN_IA') or define('IN_IA', true);
}

$config = require __DIR__ . '/../common/config/web.php';
(new \common\bases\yii\Application($config))->run();
