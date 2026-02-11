 <?php

/**
 * 项目统一入口文件
 * 所有路由请求都转发到这里，由路由解析后执行对应控制器
 */

//定义项目根目录常量
define('ROOT_PATH', dirname(__FILE__));
// 启动会话
session_start();
require ROOT_PATH . '/autoload.php';

//引入全局配置（新增，加载SALT等常量）
require ROOT_PATH . '/src/config/Config.php';

require_once ROOT_PATH . "/src/controller/HomeController.php";
use src\controller\HomeController;
$homeController = new HomeController();
$homeController->index();