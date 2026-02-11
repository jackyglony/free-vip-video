<?php
require_once 'config.php';
require_once 'service.php';

// 如果已登录，直接跳转到管理页面
if (isset($_SESSION['admin_login']) && $_SESSION['admin_login'] === true) {
  header('Location: index.php');
  exit;
}

$error = '';
// 处理登录提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = htmlspecialchars($_POST['username']);
  $password = htmlspecialchars($_POST['password']);

  $result = login($username, $password);

  if ($result) {
    loginSession($username);
    header('Location: index.php');
    exit;
  } else {
    $error = '用户名或密码错误';
  }
}
?>

<!DOCTYPE html>
<html lang="zh-CN">

<head>
  <meta charset="UTF-8">
  <title>后台登录</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/typicons/2.0.9/typicons.min.css'>
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.0/animate.min.css'>
  <link rel="stylesheet" href="/asset.php/css/login.css">
</head>

<body>
  <div class="animated bounceInDown">
    <div class="container">

      <?php if (isset($errorMsg)): ?>
        <div class="error animated tada " id="msg"><?= $errorMsg ?></div>
      <?php endif; ?>

      <form method="post" name="form" class="box">
        <h4>后台管理</h4>
        <input type="text" name="username" placeholder="UserName" autocomplete="off" required value="<?= $_POST['username'] ?? '' ?>">
        <input type="password" name="password" placeholder="Passsword" id="pwd" autocomplete="off" required>
        <input type="submit" value="登录" class="btn1">

      </form>
      <a href="/" class="dnthave">Back Home</a>
    </div>
    <div class="footer">
      <span>

      </span>
    </div>
  </div>
</body>

</html>