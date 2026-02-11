<?php
/**
 * 自动加载类文件
 * 实现PSR-4简单适配，匹配src/下的命名空间
 */
spl_autoload_register(function ($className) {
    // 命名空间前缀（我们的核心代码都在Src命名空间下）
    $namespacePrefix = 'src\\';
    // 命名空间对应的目录路径
    $namespaceDir = __DIR__ . '/src/';
    
    // 检查类名是否包含我们的命名空间前缀
    $prefixLength = strlen($namespacePrefix);
    if (strncmp($namespacePrefix, $className, $prefixLength) !== 0) {
        return; // 不匹配，交给其他自动加载函数处理
    }
    
    // 截取去掉命名空间前缀后的类名
    $relativeClassName = substr($className, $prefixLength);
    // 把命名空间的反斜杠替换为目录分隔符，拼接成文件路径
    $file = $namespaceDir . str_replace('\\', '/', $relativeClassName) . '.php';
    
    // 如果文件存在，就引入它
    if (file_exists($file)) {
        require $file;
    }
});