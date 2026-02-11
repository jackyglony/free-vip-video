<?php

require_once 'config.php';
// 验证登录状态
checkLogin();
//
$username = getLoginUsername();
?>

<!DOCTYPE html>
<html lang="zh-CN">

<head>
  <meta charset="UTF-8">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>后台管理系统</title>
  <!-- 静态资源用绝对路径，避免404 -->
  <link rel="stylesheet" href="/asset.php/css/admin.css">
  <link rel="stylesheet" href="/asset.php/css/admin-iframe.css">
  <link href="/asset.php/css/bootstrap.min.css" rel="stylesheet">
  <script src="/asset.php/js/jquery.min.js"></script>
  <script src="/asset.php/js/bootstrap.min.js"></script>
  <script src="/asset.php/js/toast.js"></script>

  <style>
    /* 核心：侧边栏折叠/展开的基础样式 */
    :root {
      --sidebar-width: 200px;
      /* 侧边栏展开宽度 */
      --sidebar-collapsed-width: 0;
      /* 折叠宽度 */
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Microsoft Yahei", sans-serif;
      background: #f5f5f5;
      overflow: hidden;
      /* 防止整体滚动 */
    }

    /* 顶部导航 */
    .admin-header {
      height: 60px;
      line-height: 60px;
      background: #2c3e50;
      color: white;
      padding: 0 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      position: relative;
      z-index: 10;
    }

    .admin-header .collapse-btn {
      width: 36px;
      height: 36px;
      line-height: 36px;
      text-align: center;
      background: #1abc9c;
      border-radius: 50%;
      cursor: pointer;
      margin-right: 20px;
    }

    .admin-header .user-info {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .admin-header a {
      color: white;
      text-decoration: none;
    }

    /* 侧边栏容器：支持折叠/展开 */
    .sidebar-container {
      display: flex;
      height: calc(100vh - 60px);
      transition: all 0.3s ease;
      /* 平滑过渡 */
    }

    /* 侧边栏 */
    .admin-sidebar {
      width: var(--sidebar-width);
      background: #34495e;
      color: white;
      height: 100%;
      overflow-y: auto;
      transition: all 0.3s ease;
    }

    /* 侧边栏折叠状态 */
    .sidebar-collapsed .admin-sidebar {
      width: var(--sidebar-collapsed-width);
    }

    .admin-sidebar ul {
      list-style: none;
    }

    .admin-sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 12px 20px;
      border-bottom: 1px solid #2c3e50;
      transition: background 0.2s;
    }

    .admin-sidebar a:hover,
    .admin-sidebar a.active {
      background: #1abc9c;
    }

    /* 内容区：适配侧边栏折叠 */
    .admin-content {
      flex: 1;
      height: 100%;
      overflow-y: auto;
      padding: 0;
    }

    .admin-iframe {
      width: 100%;
      height: 100%;
      border: none;
    }
  </style>
</head>

<body>
  <!-- 顶部导航 -->
  <div class="admin-header">
    <div style="display: flex; align-items: center;">
      <!-- 侧边栏折叠/展开按钮 -->
      <div class="collapse-btn" id="collapseBtn">≡</div>
      <div class="header-title">后台管理系统 </div>
    </div>
    <div class="user-info">
      欢迎，<?= $username ?>！
      <a href="logout.php">退出登录</a>
    </div>
  </div>

  <!-- 侧边栏+内容区容器 -->
  <div class="sidebar-container" id="sidebarContainer">
    <!-- 侧边栏 -->
    <div class="admin-sidebar" id="adminSidebar">
      <ul>
        <li>

          <a href="?page=dashboard" data-href="?page=dashboard">
            <i class="bi bi-speedometer2"></i> <span class="sidebar-text">仪表盘</span>
          </a>
        </li>
        <li>
          <a href="?page=video" data-href="?page=video">
            <i class="bi bi-people"></i> <span class="sidebar-text">解析地址</span>
          </a>
        </li>
        <li><a href="?page=settings" data-href="?page=settings">
            <i class="bi bi-gear"></i> <span class="sidebar-text">系统设置</span>
          </a>
        </li>
      </ul>
    </div>

    <!-- iframe内容区 -->
    <div class="admin-content">

      <?php
      // 根据页面参数加载不同内容
      $page = $_GET['page'] ?? 'dashboard';
      switch ($page) {
        case 'dashboard':
          include 'pages/dashboard.php';
          break;
        case 'settings':
          include 'pages/settings.php';
          break;
        case 'video':
          include 'pages/video.php';
          break;
        default:
          include 'pages/dashboard.php';
      }
      ?>
    </div>
  </div>

  <script>
    $(function() {
      // 从localStorage读取侧边栏状态（刷新保留）
      const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
      if (isCollapsed) {
        $('#sidebarContainer').addClass('sidebar-collapsed');
        $('#collapseBtn').text('☰'); // 折叠时按钮图标切换
      }

      // 折叠/展开按钮点击事件
      $('#collapseBtn').click(function() {
        const $container = $('#sidebarContainer');
        const isNowCollapsed = $container.hasClass('sidebar-collapsed');

        // 切换状态
        $container.toggleClass('sidebar-collapsed');
        // 保存状态到localStorage
        localStorage.setItem('sidebarCollapsed', !isNowCollapsed);
        // 切换按钮图标
        $(this).text(isNowCollapsed ? '≡' : '☰');
      });

      //侧边栏菜单点击：切换iframe src + 高亮当前菜单
      $('.admin-sidebar a').click(function() {
        const href = $(this).attr('data-href');
        if (href) {
          $('#adminIframe').attr('src', href);
          // 移除所有高亮，给当前菜单加高亮
          $('.admin-sidebar a').removeClass('active');
          $(this).addClass('active');
        }
      });
    });
  </script>
</body>

</html>