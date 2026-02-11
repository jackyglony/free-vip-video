<head>
  <meta charset="utf-8" />
  <title><?= htmlspecialchars($webSiteInfo['site_title'] ?? '全网解析') ?> </title>
  <meta name="keywords" content="<?= htmlspecialchars($webSiteInfo['site_keywords'] ?? '优酷VIP解析,爱奇艺VIP解析,腾讯VIP解析,乐视VIP解析,芒果VIP解析,全网视频解析,VIP在线解析,视频VIP在线解析,VIP视频在线解析') ?>" />
  <meta name="description" content="<?= htmlspecialchars($webSiteInfo['site_desc'] ?? '本站为广大网友提供优酷VIP解析，爱奇艺VIP解析，腾讯VIP解析，乐视VIP解析，芒果VIP解析等解析服务，让你省去购买视频VIP费用，欢迎大家收藏本站，并将它介绍给您的朋友！') ?>" />

  <meta name=viewport content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=no">
  <link rel="stylesheet" href="asset.php/css/styles.css" />
  <link rel="stylesheet" href="asset.php/css/bootstrap.min.css">
  <script src="asset.php/js/jquery.min.js"></script>
  <script src="asset.php/js/bootstrap.min.js"></script>

  <!--浏览器标签ico-->
  <link rel="shortcut icon" href="<?= htmlspecialchars($webSiteInfo['site_ico'] ?? 'favicon.ico') ?>" />
  <!--书签标签-->
  <link rel="bookmark" href="<?= htmlspecialchars($webSiteInfo['site_ico'] ?? 'favicon.ico') ?>" />
  <!--苹果桌面标题-->
  <meta name="apple-mobile-web-app-title" content="<?= htmlspecialchars($webSiteInfo['site_title'] ?? '全网解析') ?>">
  <!--苹果桌面图标-->
  <link rel="apple-touch-icon-precomposed" sizes="180x180" href="<?= htmlspecialchars($webSiteInfo['site_ico'] ?? 'favicon.ico') ?>">
</head>