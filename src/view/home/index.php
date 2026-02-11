<!DOCTYPE html>
<html lang="zh-CN">

<head>
  <?php
  // 引入公共头部
  require __DIR__ . '/../components/head.php';
  ?>

  <script>
    function openTutorial() {
      console.log('[test:(29)]:: openTutorial >>> ')
    }

    function handleIframeLoad() {
      console.log('[test:(35)]:: handleIframeLoad >>> ')
    }

    function handleIframeError() {
      console.log('[test:(40)]:: handleIframeError >>> ')
    }
  </script>
</head>
<body>

  <div class="container app-container">
    <div class="flex-line">
      <!--用户提示模块-->
      <div class="alert-box flex-column" style="gap:10px;">
        <span>温馨提示</span>
        <span>😘 如遇播放广告，为解析接口自带内容，请勿相信。所有解析工具均来自网上，本站不做任何解析，本程序仅做学习交流，请勿用于非法用途，谢谢合作！😘</span>
      </div>
    </div>
    <!-- 播放器 -->
    <div class="player-wrapper">
      <!-- src="iframeUrl" -->
      <iframe id="frameId" class="video-player" allowfullscreen allowtransparency onload="handleIframeLoad()" onerror="handleIframeError()"></iframe>
    </div>

    <?php
    if (isset($videoParserList)) {
      require __DIR__ . '/../components/controll.php';
    }
    ?>
    <?php require __DIR__ . '/../components/playerext.php'; ?>

    <?php require __DIR__ . '/../components/footer.php'; ?>
  </div>

</body>

</html>