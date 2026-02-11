<?php
/**
 * 静态资源路径工具类
 * 功能：统一生成绝对路径的资源URL，适配所有路由层级
 * 
 * 
 */
namespace src\utils;

class AssetHelper
{
    /**
     * 生成静态资源绝对URL
     * @param string $path 资源相对路径（如css/login.css、js/admin.js）
     * @return string 绝对路径URL（如/asset.php/css/login.css）
     */
    public static function getAssetUrl($path)
    {
        // 拼接根路径，确保以/开头
        return '/' . ltrim('asset.php/' . $path, '/');
    }
}