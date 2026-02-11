<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <?php // 引入公共头部
      require __DIR__ . '/../components/head.php';
  ?>
    <title>404 - 页面不存在</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .error-container {
            text-align: center;
            padding: 50px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
        }
        .error-code {
            font-size: 80px;
            color: #d9534f;
            margin-bottom: 20px;
        }
        .error-desc {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
        }
        .error-back {
            display: inline-block;
            padding: 10px 20px;
            background-color: #2f5496;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .error-back:hover {
            background-color: #234177;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">404</div>
        <div class="error-desc">抱歉，你访问的页面不存在或已被删除</div>
        <a href="?" class="error-back">返回网站首页</a>
    </div>
</body>
</html>