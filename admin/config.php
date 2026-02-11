<?php
// 开启会话
session_start();

// 密码加密盐值（你需要的$salt="57423"）
define('SALT', 'Mr244Ka8QVFBkk5A6jxC');
define('SESSION_EXPIRE', 1800); // Session过期时间30分钟

define('DB_PATH', __DIR__ . '/../data/data.db3'); // 数据库路径

// 权限验证函数
function checkLogin()
{
  if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    logout();
    header('Location: login.php');
    exit;
  }

  $now = time();
  if ($now - $_SESSION['login_time'] > SESSION_EXPIRE) {
    logout();
    header('Location: login.php');
    exit;
  }
  // 刷新登录时间（活跃时延长有效期）
  $_SESSION['login_time'] = $now;
  return true;
}

/**
 * 创建登录态（登录成功后调用）
 * @param string $username 登录用户名
 * @return bool
 */
function loginSession($username)
{
  // 清空旧Session，避免残留
  $_SESSION = [];
  // 设置登录标识
  $_SESSION['admin_login'] = true;
  $_SESSION['admin_username'] = $username;
  // 记录登录时间
  $_SESSION['login_time'] = time();
  return true;
}


function logout(){
  unset($_SESSION['admin_login']);
  unset($_SESSION['admin_username']);
  unset($_SESSION['login_time']);
  // 销毁会话
  session_destroy();
}

/**
 * 获取当前登录用户名（鉴权通过后调用）
 * @return string|null
 */
function getLoginUsername()
{
  return $_SESSION['admin_username'] ?? null;
}

