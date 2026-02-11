<?php
require_once 'service.php';

$config = getWebSiteConfig();

//表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  //
  $webSiteInfor = [
    "id" => $config['id'],
    'site_title' => htmlspecialchars($_POST['site_title'] ?? ''),
    'site_desc' => htmlspecialchars($_POST['site_desc'] ?? ''),
    'site_keywords' => htmlspecialchars($_POST['site_keywords'] ?? ''),
    'site_ico' => htmlspecialchars($_POST['site_ico'] ?? '')
  ];
  updateSiteConfig($webSiteInfor);
  //刷新数据
  $config = getWebSiteConfig();

}

?>

<div class="iframe-container">
  <h2>系统设置</h2>
  <hr>
  <div class="form-container">
    <form id="configForm" method="POST">
      <div class="form-group">
        <label for="site_title">网站标题 <span style="color: red;">*</span></label>
        <input type="text" id="site_title" name="site_title" value="<?= htmlspecialchars($config['site_title'] ?? '') ?>" placeholder="请输入网站标题" required>
        <div class="form-tip">显示在网站顶部、浏览器标签页的标题</div>
      </div>

      <div class="form-group">
        <label for="site_desc">网站描述</label>
        <textarea id="site_desc" name="site_desc" placeholder="请输入网站描述（不超过200个字符）"><?= htmlspecialchars($config['site_desc'] ?? '') ?></textarea>
        <div class="form-tip">用于SEO优化，简要描述网站功能</div>
      </div>

      <div class="form-group">
        <label for="site_keywords">网站关键词</label>
        <input type="text" id="site_keywords" name="site_keywords" value="<?= htmlspecialchars($config['site_keywords'] ?? '') ?>" placeholder="请输入网站关键词，多个用英文逗号分隔">
        <div class="form-tip">示例：视频解析,抖音解析,快手解析</div>
      </div>

      <div class="form-group">
        <label for="site_ico">网站LOGO</label>
        <input type="text" id="site_ico" name="site_ico" value="<?= htmlspecialchars($config['site_ico'] ?? '') ?>" placeholder="favicon.ico">
        <div class="form-tip">提示：favicon.ico 存放在项目中的Public文件夹下</div>
      </div>

      <div class="form-group">
        <button type="submit" class="submit-btn" id="saveBtn">保存设置</button>
      </div>
    </form>
  </div>
</div>