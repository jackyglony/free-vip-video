<?php
/**
 * 静态资源中转代理脚本
 * 支持优雅路径：asset_proxy.php/css/styles.css（去除?path=查询参数）
 * 用于访问非public目录下的assert静态资源，避免暴露核心目录
 */

// 定义允许访问的资源类型
$allowedMimeTypes = [
    'css'  => 'text/css',
    'js'   => 'application/javascript',
    'png'  => 'image/png',
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'gif'  => 'image/gif',
    'ico'  => 'image/x-icon'
];

//解析 asset_proxy.php 后面的资源路径（替代 $_GET['path']）
$assetPath = '';
//获取前端传递的资源路径参数（如：css/styles.css）
// $assetPath = $_GET['path'] ?? '';
// 优先使用 PATH_INFO（PHP内置，直接获取脚本后的路径部分，兼容性更好）
if (!empty($_SERVER['PATH_INFO'])) {
    $assetPath = $_SERVER['PATH_INFO'];
} else {
    // 兼容无 PATH_INFO 的环境，从 REQUEST_URI 中提取
    $scriptName = $_SERVER['SCRIPT_NAME']; // 获取当前脚本路径：/asset_proxy.php
    $requestUri = $_SERVER['REQUEST_URI']; // 获取完整请求路径：/asset_proxy.php/css/styles.css
    // 截取脚本名后面的部分，即为资源路径
    $assetPath = substr($requestUri, strlen($scriptName));
}

// 清理资源路径（关键：去除开头的 /、处理多余的斜杠，避免路径错误）
$assetPath = trim($assetPath, '/'); // 去除首尾的 /，得到：css/styles.css
if (empty($assetPath)) {
    header("HTTP/1.1 400 Bad Request");
    echo "缺少静态资源路径（示例：asset_proxy.php/css/styles.css）";
    exit();
}

// 解析资源后缀，验证是否允许访问
$fileExt = strtolower(pathinfo($assetPath, PATHINFO_EXTENSION));
if (!isset($allowedMimeTypes[$fileExt])) {
    header("HTTP/1.1 403 Forbidden");
    echo "不允许访问该类型的资源，支持的类型：" . implode(', ', array_keys($allowedMimeTypes));
    exit();
}

// 拼接 assert 目录下的实际文件路径（和原有逻辑一致，无需修改）
// __DIR__ 是 public 目录，../ 回到项目根目录，找到 assert 目录
$realAssetFile = __DIR__ . '/assert/' . $assetPath;

//检查文件是否存在且为正常文件
if (!file_exists($realAssetFile) || !is_file($realAssetFile)) {
    header("HTTP/1.1 404 Not Found");
    echo "静态资源不存在：" . $assetPath;
    exit();
}

// 发送对应的响应头，输出文件内容（和原有逻辑一致，无需修改）
header("Content-Type: " . $allowedMimeTypes[$fileExt]);
header("Content-Length: " . filesize($realAssetFile));
// 输出文件内容（直接读取并输出，高效且节省内存）
readfile($realAssetFile);
exit();