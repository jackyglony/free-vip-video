<?php
session_start();
// 清除登录状态
unset($_SESSION['admin_login']);
unset($_SESSION['admin_username']);
// 销毁会话
session_destroy();
// 跳转到登录页
header('Location: login.php');
exit;
?>